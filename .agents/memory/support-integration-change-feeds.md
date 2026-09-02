---
name: Support integration change feeds
description: Why external support synchronization uses monotonic events instead of ticket timestamps.
---

External support synchronization must advance through monotonic database event
IDs and treat repeated ticket events as upserts. Do not use a ticket's
`updated_at` plus ID as the sole incremental cursor.

**Why:** Laravel's normal timestamp columns may have only second-level
precision. Multiple changes to the same ticket within one second can retain the
same `(updated_at, id)` pair and be permanently skipped by a strict cursor.
Message and attachment mutations can also change a conversation without a
reliable ticket timestamp transition.

**How to apply:** Emit an event for every externally visible ticket,
message, or attachment mutation. Consumers persist the last event cursor,
refetch the referenced complete thread, and upsert by the stable internal
ticket ID.

Spark's public support form is the ticket-entry point. After Spark creates a
ticket, its backend must import it into PULSE through the authenticated API and
PULSE associates it with an existing user by exact email match.

**Why:** A static external support link cannot create a PULSE dashboard record
by itself. Users still need the imported thread in PULSE so they can reply and
track status without using the Spark admin interface.

**How to apply:** Keep the shared secret server-side, make Spark's creation
callback idempotent with stable external ticket/message IDs, and preserve the
email-matching requirement in integration changes.