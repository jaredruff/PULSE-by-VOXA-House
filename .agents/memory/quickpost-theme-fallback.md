---
name: QuickPost theme fallback — all three registration points
description: When adding a preset-folder fallback for missing themes, three places in the codebase all need the same is_dir guard or the site still crashes.
---

# QuickPost theme fallback — all three registration points

## The rule
When the active theme has no preset folder on disk, the fallback to `default` must be applied in **all three** places that resolve the active template slug, not just the helper function.

## The three places

1. **`helpers.php: activeTemplate()`** — returns the dot-notation view prefix (`presets.default.`) or asset path prefix (`assets/presets/default/`). Already has the `is_dir` fallback.

2. **`helpers.php: activeTemplateName()`** — returns the raw DB slug *for UI display only* (e.g. the "Active" badge on theme cards). Intentionally has NO fallback — it must show the designated slug, not the rendered slug.

3. **`AppServiceProvider.php: boot()`** — registers `Template` and `UserTemplate` Laravel view namespaces using `resource_path('views/presets/' . activeTemplateName())`. This is what resolves `view('home')` → `Template::home`. **Must get the same is_dir fallback**, or any page using the Template namespace will throw "View [X] not found" → 500.

## Why it's easy to miss
`activeTemplate()` and `AppServiceProvider` look like they're doing different things (one builds a string, one registers a namespace path), but they both ultimately determine where blade views are loaded from. Fixing only the helper leaves the namespace pointing at the missing folder.

## How to apply
Whenever changing theme-resolution logic, grep for all three:
```
grep -rn "activeTemplate\|activeTemplateName" app/ resources/
```
Ensure any fallback logic is consistent across all call sites. The pattern in AppServiceProvider:
```php
$templateSlug = activeTemplateName();
if (!is_dir(resource_path('views/presets/' . $templateSlug))) {
    $templateSlug = 'default';
}
View::addNamespace('Template', resource_path('views/presets/'.$templateSlug));
View::addNamespace('UserTemplate', resource_path('views/presets/'.$templateSlug.'/user'));
```
