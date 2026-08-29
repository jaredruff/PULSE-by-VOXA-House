---
name: Resend sender-domain verification
description: How to diagnose reset-email failures when the configured sender looks valid but Resend rejects it.
---

Before relying on a configured Resend sender domain, query the live Resend domains API using the project’s configured account and require a `verified` status. Do not trust old migration comments or past verification checks.

**Why:** Domain verification is specific to the Resend account behind the active key and can change. The application may catch provider errors and continue to the verification screen, making a rejected email look successfully sent.

**How to apply:** For missing password-reset or notification emails, inspect recorded provider errors and compare the sender domain against the live domain list before changing recipients, templates, or reset logic.