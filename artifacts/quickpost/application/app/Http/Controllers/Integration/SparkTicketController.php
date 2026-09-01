<?php

namespace App\Http\Controllers\Integration;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\SparkMessageLink;
use App\Models\SparkTicketEvent;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class SparkTicketController extends Controller
{
    private const STATUS_NAMES = [
        Status::TICKET_OPEN => 'open',
        Status::TICKET_ANSWER => 'answered',
        Status::TICKET_REPLY => 'customer_reply',
        Status::TICKET_CLOSE => 'closed',
    ];

    private const STATUS_VALUES = [
        'open' => Status::TICKET_OPEN,
        'answered' => Status::TICKET_ANSWER,
        'customer_reply' => Status::TICKET_REPLY,
        'closed' => Status::TICKET_CLOSE,
    ];

    private const PRIORITY_NAMES = [
        Status::PRIORITY_LOW => 'low',
        Status::PRIORITY_MEDIUM => 'medium',
        Status::PRIORITY_HIGH => 'high',
    ];

    public function health(): JsonResponse
    {
        return response()->json([
            'data' => [
                'service' => 'pulse-spark-support',
                'version' => 'v1',
                'status' => 'ok',
            ],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cursor' => ['nullable', 'string', 'max:512'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $limit = (int) ($validated['limit'] ?? 50);
        $afterEventId = 0;

        if (isset($validated['cursor'])) {
            $afterEventId = $this->decodeCursor($validated['cursor']);
            if ($afterEventId === null) {
                return response()->json([
                    'error' => [
                        'code' => 'invalid_cursor',
                        'message' => 'The supplied cursor is invalid.',
                    ],
                ], 422);
            }
        }

        $events = SparkTicketEvent::query()
            ->where('id', '>', $afterEventId)
            ->with([
                'ticket' => fn ($query) => $query
                    ->with('user')
                    ->withCount('supportMessage'),
            ])
            ->orderBy('id')
            ->limit($limit + 1)
            ->get();

        $hasMore = $events->count() > $limit;
        $events = $events->take($limit)->values();
        $lastEvent = $events->last();

        return response()->json([
            'data' => $events
                ->filter(fn (SparkTicketEvent $event) => $event->ticket !== null)
                ->map(fn (SparkTicketEvent $event) => [
                    'event_id' => (string) $event->id,
                    'ticket' => $this->serializeTicketSummary($event->ticket),
                ])
                ->values(),
            'meta' => [
                'limit' => $limit,
                'has_more' => $hasMore,
                'next_cursor' => $lastEvent
                    ? $this->encodeCursor($lastEvent->id)
                    : ($validated['cursor'] ?? null),
            ],
        ]);
    }

    public function show(string $ticket): JsonResponse
    {
        $supportTicket = $this->findTicket($ticket);
        $supportTicket->load([
            'user',
            'supportMessage' => fn ($query) => $query
                ->with(['admin', 'attachments'])
                ->orderBy('id'),
        ]);

        $links = SparkMessageLink::query()
            ->whereIn('support_message_id', $supportTicket->supportMessage->pluck('id'))
            ->get()
            ->keyBy('support_message_id');

        return response()->json([
            'data' => [
                ...$this->serializeTicketSummary($supportTicket),
                'messages' => $supportTicket->supportMessage
                    ->map(fn (SupportMessage $message) => $this->serializeMessage($message, $links->get($message->id)))
                    ->values(),
            ],
        ]);
    }

    public function storeReply(Request $request, string $ticket): JsonResponse
    {
        $validated = $request->validate([
            'external_message_id' => ['required', 'string', 'max:128'],
            'message' => ['required', 'string', 'max:20000'],
            'sender_name' => ['nullable', 'string', 'max:120'],
            'expected_updated_at' => ['required', 'date'],
        ]);

        $supportTicket = $this->findTicket($ticket);
        $existingLink = SparkMessageLink::query()
            ->where('external_message_id', $validated['external_message_id'])
            ->with('supportMessage')
            ->first();

        if ($existingLink) {
            if ($existingLink->support_ticket_id !== $supportTicket->id) {
                return response()->json([
                    'error' => [
                        'code' => 'idempotency_conflict',
                        'message' => 'That external message ID belongs to another ticket.',
                    ],
                ], 409);
            }

            if (!$existingLink->supportMessage) {
                return response()->json([
                    'error' => [
                        'code' => 'reply_in_progress',
                        'message' => 'That Spark reply is still being processed. Retry shortly.',
                    ],
                ], 409);
            }

            return response()->json([
                'data' => $this->serializeMessage($existingLink->supportMessage, $existingLink),
                'meta' => ['idempotent_replay' => true],
            ]);
        }

        $admin = $this->replyAdmin();
        if (!$admin) {
            return response()->json([
                'error' => [
                    'code' => 'reply_admin_not_configured',
                    'message' => 'No local PULSE admin is available to attribute the Spark reply.',
                ],
            ], 503);
        }

        [$message, $link, $idempotentReplay] = DB::transaction(function () use ($supportTicket, $validated, $admin) {
            $now = now();
            DB::table('spark_message_links')->insertOrIgnore([
                'support_ticket_id' => $supportTicket->id,
                'support_message_id' => null,
                'external_message_id' => $validated['external_message_id'],
                'sender_name' => $validated['sender_name'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $link = SparkMessageLink::query()
                ->where('external_message_id', $validated['external_message_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($link->support_ticket_id !== $supportTicket->id) {
                throw new HttpResponseException(response()->json([
                    'error' => [
                        'code' => 'idempotency_conflict',
                        'message' => 'That external message ID belongs to another ticket.',
                    ],
                ], 409));
            }

            if ($link->support_message_id) {
                $existingMessage = SupportMessage::query()
                    ->with(['admin', 'attachments'])
                    ->findOrFail($link->support_message_id);

                return [$existingMessage, $link, true];
            }

            $lockedTicket = SupportTicket::query()
                ->lockForUpdate()
                ->findOrFail($supportTicket->id);

            $this->assertExpectedVersion($lockedTicket, $validated['expected_updated_at']);

            if ($lockedTicket->status === Status::TICKET_CLOSE) {
                throw new HttpResponseException(response()->json([
                    'error' => [
                        'code' => 'ticket_closed',
                        'message' => 'Reopen the ticket before posting a reply.',
                    ],
                ], 409));
            }

            $message = new SupportMessage();
            $message->support_ticket_id = $lockedTicket->id;
            $message->admin_id = $admin->id;
            $message->message = $validated['message'];
            $message->save();

            $link->support_message_id = $message->id;
            $link->save();

            $lockedTicket->status = Status::TICKET_ANSWER;
            $lockedTicket->last_reply = now();
            $lockedTicket->save();

            return [$message, $link, false];
        });

        if (!$idempotentReplay) {
            $this->notifyRequester($supportTicket, $validated['message']);
        }

        $message->setRelation('admin', $admin);
        $message->setRelation('attachments', collect());

        return response()->json([
            'data' => $this->serializeMessage($message, $link),
            'meta' => ['idempotent_replay' => $idempotentReplay],
        ], $idempotentReplay ? 200 : 201);
    }

    public function updateStatus(Request $request, string $ticket): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['open', 'closed'])],
            'expected_updated_at' => ['required', 'date'],
        ]);

        $supportTicket = DB::transaction(function () use ($ticket, $validated) {
            $supportTicket = SupportTicket::query()
                ->whereKey($ticket)
                ->lockForUpdate()
                ->firstOrFail();

            $this->assertExpectedVersion($supportTicket, $validated['expected_updated_at']);
            $supportTicket->status = self::STATUS_VALUES[$validated['status']];
            $supportTicket->save();

            return $supportTicket;
        });

        $supportTicket->loadCount('supportMessage')->load('user');

        return response()->json([
            'data' => $this->serializeTicketSummary($supportTicket),
        ]);
    }

    private function findTicket(string $ticket): SupportTicket
    {
        return SupportTicket::query()->findOrFail($ticket);
    }

    private function replyAdmin(): ?Admin
    {
        $configuredAdminId = config('services.spark.reply_admin_id');

        if ($configuredAdminId) {
            return Admin::query()->find($configuredAdminId);
        }

        return Admin::query()->orderBy('id')->first();
    }

    private function notifyRequester(SupportTicket $ticket, string $message): void
    {
        try {
            $recipient = $ticket->user_id ? $ticket->user : $ticket;
            if (!$recipient) {
                return;
            }

            notify($recipient, 'ADMIN_SUPPORT_REPLY', [
                'ticket_id' => $ticket->ticket,
                'ticket_subject' => $ticket->subject,
                'reply' => $message,
                'link' => route('ticket.view', $ticket->ticket),
            ], null, (bool) $ticket->user_id);
        } catch (Throwable $exception) {
            Log::warning('Spark reply was saved but requester notification failed', [
                'ticket_id' => $ticket->id,
                'exception' => $exception::class,
            ]);
        }
    }

    private function serializeTicketSummary(SupportTicket $ticket): array
    {
        return [
            'id' => (string) $ticket->id,
            'ticket_number' => (string) $ticket->ticket,
            'requester' => [
                'type' => $ticket->user_id ? 'user' : 'guest',
                'id' => $ticket->user_id ? (string) $ticket->user_id : null,
                'name' => $ticket->name,
                'email' => $ticket->email,
            ],
            'subject' => $ticket->subject,
            'status' => self::STATUS_NAMES[$ticket->status] ?? 'unknown',
            'priority' => self::PRIORITY_NAMES[$ticket->priority] ?? 'unknown',
            'message_count' => isset($ticket->support_message_count)
                ? (int) $ticket->support_message_count
                : $ticket->supportMessage()->count(),
            'last_reply_at' => optional($ticket->last_reply)->toISOString(),
            'created_at' => optional($ticket->created_at)->toISOString(),
            'updated_at' => optional($ticket->updated_at)->toISOString(),
        ];
    }

    private function serializeMessage(SupportMessage $message, ?SparkMessageLink $link): array
    {
        $isAdmin = (int) $message->admin_id > 0;

        return [
            'id' => (string) $message->id,
            'external_message_id' => $link?->external_message_id,
            'sender' => [
                'type' => $link ? 'spark_admin' : ($isAdmin ? 'pulse_admin' : 'requester'),
                'name' => $link?->sender_name
                    ?? ($isAdmin ? $message->admin?->name : $message->ticket?->name),
            ],
            'message' => $message->message,
            'attachments' => $message->attachments->map(fn ($attachment) => [
                'id' => (string) $attachment->id,
                'filename' => basename($attachment->attachment),
            ])->values(),
            'created_at' => optional($message->created_at)->toISOString(),
        ];
    }

    private function assertExpectedVersion(SupportTicket $ticket, string $expectedUpdatedAt): void
    {
        if (!$ticket->updated_at || !$ticket->updated_at->equalTo($expectedUpdatedAt)) {
            throw new HttpResponseException(response()->json([
                'error' => [
                    'code' => 'version_conflict',
                    'message' => 'The ticket changed after Spark last read it. Fetch the ticket and retry.',
                ],
                'meta' => [
                    'current_updated_at' => optional($ticket->updated_at)->toISOString(),
                ],
            ], 409));
        }
    }

    private function encodeCursor(int $eventId): string
    {
        $payload = json_encode(['event_id' => $eventId], JSON_THROW_ON_ERROR);
        return rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    }

    private function decodeCursor(string $cursor): ?int
    {
        $decoded = base64_decode(strtr($cursor, '-_', '+/'), true);
        if ($decoded === false) {
            return null;
        }

        $payload = json_decode($decoded, true);
        if (!is_array($payload) || !isset($payload['event_id']) || !is_numeric($payload['event_id'])) {
            return null;
        }

        return max(0, (int) $payload['event_id']);
    }
}