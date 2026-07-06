---
name: CSS child-element color overrides beat inherited parent overrides
description: A child element's own explicit `color` declaration wins over an inherited parent `color`, even if the parent's rule has `!important`. Relevant when a themed override on a parent link/container isn't reaching its child text/icon spans.
---

CSS `color` is inherited, but inheritance is the *lowest*-priority source of a computed value. If a child element (e.g. a `<span>` or `<i>` inside a link) has its own `color` rule from any stylesheet, that direct declaration wins over a `color` inherited from a parent — regardless of whether the parent's rule carries `!important`. `!important` only affects priority among declarations that apply to the *same* element for the *same* property; it does not let an inherited value out-rank a non-inherited (directly targeted) one on a descendant.

**Why:** Discovered while fixing unreadable admin-sidebar text in a vendor theme: the vendor CSS set `color` directly on `.menu-title`/`.menu-icon` child spans, and a `!important` color rule on the parent `<a>`/`.nav-link` had no effect on them because the children had their own explicit (non-inherited) color source.

**How to apply:** When overriding text/icon color inside a themed component and the change doesn't visually take effect on nested elements, don't just add more `!important` to the parent selector — check whether children have their own direct color rules (in the same or another stylesheet) and target those child selectors explicitly instead.
