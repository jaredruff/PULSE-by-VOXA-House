<?php

namespace App\Http\Controllers;

use App\Mail\ActionPlanMail;
use App\Models\ActionPlanSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ActionPlanController extends Controller
{
    public function landing()
    {
        $pageTitle = 'Social Media Action Plan';
        return view('Template::action_plan', compact('pageTitle'));
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
            'q1'    => 'required|string|max:2000',
            'q2'    => 'required|string|max:2000',
            'q3'    => 'required|string|max:2000',
            'q4'    => 'required|string|max:2000',
            'q5'    => 'required|string|max:2000',
        ]);

        $submission = ActionPlanSubmission::create($data);

        try {
            Log::info('Action plan: starting AI generation');
            $planJson = $this->generateActionPlan($data);
            Log::info('Action plan: AI generation complete, parsing JSON');
            $planData = json_decode($planJson, true);

            if (!$planData || !is_array($planData)) {
                throw new \RuntimeException('Invalid JSON from AI: ' . substr($planJson, 0, 200));
            }

            $businessName = Str::limit($data['q1'], 60);

            Log::info('Action plan: starting PDF generation');
            $pdfPath = $this->generatePdf($planData, $businessName);
            Log::info('Action plan: PDF generated');
            $submission->update(['pdf_path' => $pdfPath]);

            $emailSent = false;
            try {
                Mail::to($data['email'])->send(new ActionPlanMail($pdfPath, $businessName));
                $submission->update(['email_sent' => true]);
                $emailSent = true;
            } catch (\Throwable $mailError) {
                Log::warning('Action plan email failed (PDF still available for download): ' . $mailError->getMessage());
            }

            $downloadUrl = URL::signedRoute('action-plan.download', ['id' => $submission->id]);

            return response()->json([
                'status'     => 'ok',
                'email'      => $data['email'],
                'email_sent' => $emailSent,
                'download'   => $downloadUrl,
            ]);

        } catch (\RuntimeException $e) {
            if (str_contains($e->getMessage(), 'API key') || str_contains($e->getMessage(), 'not configured')) {
                Log::error('Action plan: AI not configured — ' . $e->getMessage());
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Configuration error — please try again later.',
                ], 500);
            }
            Log::error('Action plan generation failed: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Generation failed — please try again.',
            ], 500);
        } catch (\Throwable $e) {
            Log::error('Action plan unexpected error: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'An unexpected error occurred — please try again.',
            ], 500);
        }
    }

    public function download(Request $request, int $id)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'Download link is invalid or has expired.');
        }

        $submission = ActionPlanSubmission::findOrFail($id);

        if (!$submission->pdf_path || !file_exists($submission->pdf_path)) {
            abort(404, 'Action plan not found.');
        }

        return response()->download(
            $submission->pdf_path,
            'VOXA-House-Social-Media-Action-Plan.pdf'
        );
    }

    /* ─── Private helpers ─────────────────────────────────────────────── */

    private function generateActionPlan(array $answers): string
    {
        $useReplitProxy = false;
        $baseUrl        = env('AI_INTEGRATIONS_OPENAI_BASE_URL');
        $apiKey         = env('AI_INTEGRATIONS_OPENAI_API_KEY');

        if ($baseUrl && $apiKey) {
            $useReplitProxy = true;
        } else {
            $apiKey  = env('OPENAI_API_KEY');
            $baseUrl = 'https://api.openai.com/v1';
            if (!$apiKey) {
                throw new \RuntimeException('OpenAI API key not configured');
            }
        }

        $endpoint = rtrim($baseUrl, '/') . '/chat/completions';

        $payload = [
            'messages' => [
                ['role' => 'system', 'content' => $this->systemPrompt()],
                ['role' => 'user',   'content' => $this->buildPrompt($answers)],
            ],
        ];

        if ($useReplitProxy) {
            $payload['model']                 = 'gpt-5.4-mini';
            $payload['max_completion_tokens'] = 3000;
        } else {
            $payload['model']      = 'gpt-4o-mini';
            $payload['max_tokens'] = 3000;
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json',
        ])->timeout(90)->post($endpoint, $payload);

        if (!$response->successful()) {
            throw new \RuntimeException('OpenAI API error (' . $response->status() . '): ' . substr($response->body(), 0, 300));
        }

        $content = $response->json('choices.0.message.content');

        if (!$content) {
            throw new \RuntimeException('Empty response from OpenAI');
        }

        $content = preg_replace('/^```(?:json)?\s*/m', '', $content);
        $content = preg_replace('/\s*```\s*$/m', '', $content);
        $content = trim($content);

        return $content;
    }

    private function systemPrompt(): string
    {
        return 'You are a senior social media strategist at VOXA House, a premium social media management agency. '
             . 'You specialise in helping small businesses build a consistent, professional presence across social platforms. '
             . "\n\n"
             . 'When given a client\'s questionnaire answers, produce a Social Media Action Plan structured as JSON with exactly these keys: '
             . 'executive_summary (string: 2-3 sentences), '
             . 'target_audience (string: paragraph), '
             . 'recommended_platforms (array of {platform, reason}), '
             . 'content_pillars (array of {pillar, description}), '
             . 'posting_schedule (array of {platform, frequency, best_times}), '
             . 'brand_voice (string: paragraph), '
             . 'competitive_opportunities (string: paragraph), '
             . 'ninety_day_plan (object: {phase1: {label, actions[]}, phase2: {label, actions[]}, phase3: {label, actions[]}}), '
             . 'kpis (array of strings), '
             . 'recommended_services (array of {service, reason}), '
             . 'next_steps (array of strings). '
             . 'Respond with valid JSON only. No markdown. No code fences. Just the JSON object.';
    }

    private function buildPrompt(array $a): string
    {
        return "CLIENT QUESTIONNAIRE RESPONSES:\n\n"
             . "1. About the business: {$a['q1']}\n"
             . "2. Ideal customer: {$a['q2']}\n"
             . "3. Marketing goals: {$a['q3']}\n"
             . "4. Current platforms: {$a['q4']}\n"
             . "5. Vision of success in one year: {$a['q5']}\n\n"
             . 'Please generate the Social Media Action Plan JSON now.';
    }

    private function generatePdf(array $planData, string $businessName): string
    {
        $appRoot  = dirname(base_path());
        $logoPath = $appRoot . '/assets/images/general/logo_white.png';
        $logoB64  = file_exists($logoPath)
            ? base64_encode(file_get_contents($logoPath))
            : '';

        config(['dompdf.public_path' => $appRoot]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('Template::action_plan_pdf', [
            'plan'         => $planData,
            'businessName' => $businessName,
            'date'         => now()->format('F Y'),
            'logoB64'      => $logoB64,
        ]);

        $pdf->setPaper('A4', 'portrait');

        $dir = storage_path('app/action-plans');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'action-plan-' . Str::slug($businessName) . '-' . now()->format('Y-m-d-His') . '.pdf';
        $path     = $dir . '/' . $filename;

        file_put_contents($path, $pdf->output());

        return $path;
    }
}
