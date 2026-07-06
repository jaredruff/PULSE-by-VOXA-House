---
name: Small-viewport screenshots can mislead
description: A very short screenshot viewport height can visually merge unrelated page sections, making a correct layout look broken.
---

When a page uses viewport-height-based sizing (e.g. `min-height: 92vh` on a hero section), taking a screenshot with an unusually small `viewport_size` height (e.g. 90-320px) can make the browser collapse that section's effective height, pulling later content (like a second, unrelated icon row further down the page) up right underneath the header. This can look exactly like a layout bug (e.g. "icons overlapping the logo") even though the DOM/CSS is correct.

**Why:** `vh` units are computed from the actual viewport height passed to the screenshot tool, not a fixed pixel value. A tiny requested height shrinks `92vh` proportionally, so flex/min-height layouts that assume a normal phone-sized viewport (e.g. 800px+) collapse and visually compress unrelated sections together.

**How to apply:** Before concluding a mobile layout has a real overlap/collision bug, re-verify with a realistic full mobile viewport (e.g. 390x844 or 402x874) rather than a small cropped height. If a small-height screenshot shows unexpected content, check whether the page uses `vh` units before assuming the CSS/DOM is wrong.
