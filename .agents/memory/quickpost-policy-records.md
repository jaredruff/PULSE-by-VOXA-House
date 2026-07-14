---
name: QuickPost policy records
description: How to query policy pages in the QuickPost vendor app (no Policy model).
---

Policy pages in QuickPost are stored in the `frontends` table via the `Frontend` Eloquent model.

```php
$policies = App\Models\Frontend::where('data_keys', 'policy_pages.element')->get();
// Each record: $policy->data_values->title, $policy->id
// Route: route('policy.pages', [slug($policy->data_values->title), $policy->id])
```

**Why:** The vendor app uses the generic `Frontend` / `getContent()` system for all
configurable content. There is no dedicated `Policy` model in `app/Models/`.

**How to apply:** Whenever rendering policy links in blade templates, use `Frontend`
directly — never assume a `Policy`, `Page`, or `LegalPage` model exists.
