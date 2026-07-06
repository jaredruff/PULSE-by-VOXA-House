---
name: CSS visibility toggles need matching specificity
description: Media-query display:none/block toggles can silently no-op if a pre-existing base rule has higher specificity.
---

When adding a responsive show/hide toggle (e.g. swapping between a desktop and mobile image) via a single-class selector like `.foo--desktop { display: none; }`, check whether a pre-existing base rule already sets `display` on a more specific selector for the same element (e.g. `.parent img { display: block; }`, which is class+tag = (0,1,1) vs a single class = (0,1,0)).

**Why:** The higher-specificity base rule wins regardless of source order or media query, so the toggle silently does nothing — no CSS error, the media query fires, but the element never actually changes visibility. This is easy to miss because the HTML/CSS both look correct on inspection.

**How to apply:** Write the toggle selector to match or exceed the base rule's specificity (e.g. `.parent img.foo--desktop { display: none; }` instead of `.foo--desktop { display: none; }`). Verify visually with a real screenshot at both breakpoints, not just by reading the CSS.
