---
name: Autoscale Laravel sessions
description: Why QuickPost production sessions must use PostgreSQL rather than local files.
---

QuickPost production must use the database session driver on Autoscale. Do not
switch production sessions back to local files.

**Why:** The login form GET and POST can be served by different Autoscale
instances. A CSRF token stored in one instance's local session file is absent
from another instance, producing an intermittent Laravel 419 Page Expired
response even when the credentials are correct.

**How to apply:** Keep production `SESSION_DRIVER=database` and point the
session connection at PostgreSQL. Preserve the shared application key, and
verify login with a fresh cookie jar after deployment changes.