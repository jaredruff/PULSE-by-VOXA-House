---
name: Theme CSS variable can be a decoy
description: A theme's global CSS custom property (e.g. --body-bg) can be stale/unused and not reflect the actual visual background — check computed/rendered color, not just the variable name.
---

In QuickPost/Voxa House (vendor Laravel theme), `--body-bg` in `:root` is hardcoded to `0 0% 100%` (white) and is barely used. The actual dark site background comes from hardcoded `#0a0a0a` literals sprinkled through `custom.css` on specific selectors — not from any theme variable.

**Why:** Assuming a plausibly-named CSS variable (`--body-bg`, `--dark`, etc.) reflects the current visual theme is a trap in vendor themes that were retrofitted with a dark rebrand via override CSS rather than a proper variable refactor. Using the variable produced a near-white full-bleed overlay in a new dark-themed preloader, which silently broke the page (only caught via screenshot, not code review).

**How to apply:** When building new UI that must match an existing dark/branded look in a vendor theme, grep for the literal hex color already used on visible dark elements (e.g. `grep -n "#0a0a0a"`) and reuse that literal, rather than trusting a same-sounding CSS variable. Always verify new full-screen/overlay elements with an actual screenshot before considering the change done.
