---
name: "\"Too light\" text complaints on dark themes"
description: When a user says colored/light text on a dark background looks "too light" or washed out, check font-weight and letter-spacing together with the color value, not color alone.
---

A DB-configurable accent color (e.g. an admin-set hex like `#c9a25c`, mid-lightness ~57%) can look
washed out on a near-black background even though its raw HSL lightness isn't extreme, when combined
with a thin font-weight (400-500) and wide uppercase letter-spacing. The combination of thin strokes +
letter-spacing makes a mid-lightness color read as pale/low-contrast, independent of the hue itself.

**Why:** Chasing the color value alone (bumping lightness/saturation) treats a symptom; the perceived
"lightness" of nav/menu text is often as much a font-weight problem as a color problem, especially at
small sizes (~13-14px) with uppercase tracking.

**How to apply:** When a user reports link/menu text as "too light"/washed out on a dark theme, fix both
together: bump `font-weight` (e.g. 500 -> 700) AND nudge the color brighter (e.g. base text near-white
~96-98% lightness instead of ~90%; accent color lightness +5-10% via `hsl(var(--x-h) var(--x-s)
calc(var(--x-l) + 8%))` if the accent is theme-variable-driven). Verify by forcing the hidden/hover-only
state visible in a screenshot (e.g. temporarily override `visibility`/`left`/`z-index` on an off-canvas
panel) rather than guessing from a static default-state screenshot.
