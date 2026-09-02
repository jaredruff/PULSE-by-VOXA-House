# PULSE → Spark Support Integration API

## Purpose

This API lets the Spark Admin Feedback Portal create a matching PULSE support
ticket after a user submits through Spark, read complete message threads, post
admin replies back into PULSE, and update ticket status. PULSE remains the
system of record for the user-facing conversation after import, so replies
posted by Spark appear in the existing PULSE dashboard.

## Base URL

Production:

```text
https://pulse.voxahouse.com/integrations/spark/v1
```

This path intentionally does not use `/api`, because another deployed artifact
owns that path.

## Authentication

Every request must include the shared server-to-server secret:

```http
Authorization: Bearer <SPARK_INTEGRATION_SECRET>
Accept: application/json
```

The secret must be at least 32 characters. Store it as a secret on both
services; never include it in frontend JavaScript, URLs, source control, or
request logs.

## Recommended synchronization flow

1. After Spark creates a ticket from its support form, Spark calls
   `POST /tickets` once with its ticket ID, requester email, and initial message.
2. PULSE matches the requester to an existing PULSE user by email and returns
   the stable PULSE `ticket.id` that Spark must store.
3. Spark calls `GET /tickets` and stores `meta.next_cursor`.
4. Spark repeats the request with `?cursor=<next_cursor>` until `has_more` is
   false.
5. Spark periodically calls the endpoint again with its last cursor. A
   nonempty final page still returns a cursor; an empty page echoes the supplied
   cursor.
6. When a Spark agent replies, Spark calls
   `POST /tickets/{ticket_id}/replies` with a stable, unique Spark message ID.
7. PULSE stores the reply in the same thread the requester sees and marks the
   ticket `answered`.
8. Ticket, message, and attachment changes append a monotonic change event, so
   the conversation appears in Spark's next incremental poll even when several
   changes happen within the same second.

Spark should treat delivery as at-least-once. Reply creation is idempotent when
the same `external_message_id` is retried.

## Endpoints

### Health

```http
GET /health
```

Response:

```json
{
  "data": {
    "service": "pulse-spark-support",
    "version": "v1",
    "status": "ok"
  }
}
```

### Import a newly created Spark ticket

Spark must call this immediately after its support form successfully creates a
ticket:

```http
POST /tickets
Content-Type: application/json

{
  "external_ticket_id": "spark-ticket-84321",
  "external_ticket_url": "https://spark.bdrt.net/tickets/84321",
  "requester_name": "Demo Customer",
  "requester_email": "customer@example.com",
  "subject": "Scheduled post did not publish",
  "priority": "medium",
  "external_message_id": "spark-message-1001",
  "message": "My scheduled post is still pending."
}
```

- `external_ticket_id` and `external_message_id` are required stable Spark IDs.
- `external_ticket_url` is optional.
- `priority` is optional: `low`, `medium`, or `high`; default is `medium`.
- PULSE matches `requester_email` to the user's PULSE account. When it matches,
  the ticket appears in that user's `/ticket` dashboard.
- First creation returns `201`. Retrying the same IDs returns `200` without
  creating a duplicate ticket or message.
- Spark must save the returned PULSE `data.id` and use it for reply/status URLs.

### List changed tickets

```http
GET /tickets?limit=50&cursor=<cursor>
```

- `limit`: optional, 1–100, default 50
- `cursor`: optional opaque cursor returned by the previous request
Spark must not inspect or modify cursor contents.

Each item contains an `event_id` and a `ticket`. The same ticket can appear more
than once when it changes several times; Spark should upsert by `ticket.id`.
Creating, editing, or deleting a message or attachment emits a new event.
Ticket deletion is not part of v1.

### Get one full conversation

```http
GET /tickets/{ticket_id}
```

`ticket_id` is PULSE's stable internal support-ticket ID. The separate
`ticket_number` field is the number displayed to users.

The response includes requester details and messages in oldest-first order.
Message sender types are `requester`, `pulse_admin`, and `spark_admin`.

### Post a Spark reply

```http
POST /tickets/{ticket_id}/replies
Content-Type: application/json

{
  "external_message_id": "spark-message-7f9d1c",
  "sender_name": "Support Agent",
  "message": "Thanks — we have updated your account.",
  "expected_updated_at": "2026-09-01T19:13:37.000000Z"
}
```

- `external_message_id` is required, unique, and limited to 128 characters.
- `message` is required and limited to 20,000 characters.
- `sender_name` is optional and limited to 120 characters.
- `expected_updated_at` is required and must come from the latest ticket fetch.
- First creation returns `201` with `idempotent_replay: false`.
- Retrying the same message ID for the same ticket returns `200` with
  `idempotent_replay: true`.
- Reusing a message ID on another ticket returns `409`.

### Update ticket status

```http
PATCH /tickets/{ticket_id}/status
Content-Type: application/json

{
  "status": "closed",
  "expected_updated_at": "2026-09-01T19:13:37.000000Z"
}
```

Allowed values are `open` and `closed`. A Spark reply automatically sets the
ticket to `answered`; only a requester reply can set `customer_reply`.

If the ticket changed after Spark fetched it, reply and status endpoints return
`409 version_conflict`. Fetch the latest ticket and retry the human action.

## Errors

Authentication and integration-specific errors use this shape:

```json
{
  "error": {
    "code": "unauthorized",
    "message": "A valid bearer token is required."
  }
}
```

Laravel validation errors use:

```json
{
  "message": "The message field is required.",
  "errors": {
    "message": [
      "The message field is required."
    ]
  }
}
```

Relevant HTTP statuses:

- `401`: missing or invalid bearer token
- `404`: ticket not found
- `409`: idempotency key belongs to another ticket
- `422`: validation error or invalid cursor
- `429`: rate limit exceeded
- `503`: integration secret or reply-attribution admin is not configured

## Current v1 boundaries

- Attachments are listed as metadata but binary download/upload is not part of
  v1.
- Spark uses polling for changes. A webhook can be added after the Spark team
  provides an authenticated callback URL and delivery contract.
- The PULSE “Ask Your Support” button opens Spark's support form. Spark must call
  `POST /tickets` after creation; a static link alone cannot create a PULSE
  record.
- Requester email must match the PULSE account email for the ticket to appear in
  that user's dashboard.