---
name: Theming vendor admin panels without editing the vendor stylesheet
description: Pattern for rebranding a large vendor/CodeCanyon-style admin CSS file safely
---

When a vendor admin panel ships one huge hand-rolled CSS file (thousands of lines, hardcoded hex colors mixed with a few CSS custom properties), don't edit it in place for a rebrand/theme change.

**Why:** the vendor file is dense, inconsistently uses CSS variables vs. hardcoded hex, and re-theming by variable overrides alone (e.g. just flipping `--primary-h/s/l`) misses many hardcoded colors (headings, `.bg--white`, `.form-control`, tables) — leaving a half-themed UI.

**How to apply:**
- Look for an empty/near-empty "custom" or "override" stylesheet already wired into the `<head>` after the vendor CSS (these vendor templates often ship one for exactly this purpose) and put the full theme override there — it wins the cascade for free since it loads last.
- Watch for page-specific stylesheets pushed via template stacks (e.g. Blade `@push('style')`) that load *after* your override file — those need direct edits since your override loses the cascade order there.
- Regenerate logo/favicon assets to the vendor's exact expected file paths and pixel dimensions (check the app's own file-info/asset-size config rather than guessing).
- If editing a vendor CSS file directly, check line endings first (`od -c` or similar) — CRLF files silently break exact-string edit tools; use `sed`/`perl` instead.
