<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Frontend;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    /**
     * Static, non-content routes to always include in the sitemap.
     * Kept in sync with routes/web.php's SiteController group.
     */
    protected array $staticRoutes = [
        ['name' => 'home', 'priority' => '1.0', 'changefreq' => 'daily'],
        ['name' => 'pricing', 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['name' => 'features', 'priority' => '0.8', 'changefreq' => 'weekly'],
        ['name' => 'blogs', 'priority' => '0.7', 'changefreq' => 'daily'],
        ['name' => 'contact', 'priority' => '0.5', 'changefreq' => 'monthly'],
        ['name' => 'cookie.policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
    ];

    public function sitemap()
    {
        $urls = Cache::remember('sitemap.xml.entries', 300, function () {
            $urls = [];

            foreach ($this->staticRoutes as $route) {
                $urls[] = [
                    'loc' => route($route['name']),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => $route['changefreq'],
                    'priority' => $route['priority'],
                ];
            }

            // Dynamic content pages managed via the Page model (e.g. about-us),
            // excluding the ones already covered above by named routes.
            $excludedSlugs = ['/', 'blog', 'contact', 'pricing'];
            Page::query()->get(['slug', 'updated_at'])->each(function ($page) use (&$urls, $excludedSlugs) {
                if (in_array($page->slug, $excludedSlugs, true)) {
                    return;
                }
                $urls[] = [
                    'loc' => route('pages', [$page->slug]),
                    'lastmod' => optional($page->updated_at)->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ];
            });

            // Policy pages (privacy policy, terms of service, etc.)
            Frontend::where('data_keys', 'policy_pages.element')->get()->each(function ($policy) use (&$urls) {
                $title = $policy->data_values->title ?? null;
                if (!$title) {
                    return;
                }
                $urls[] = [
                    'loc' => route('policy.pages', [slug($title), $policy->id]),
                    'lastmod' => optional($policy->updated_at)->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'yearly',
                    'priority' => '0.3',
                ];
            });

            // Blog posts
            Frontend::where('data_keys', 'blog.element')->latest()->get()->each(function ($blog) use (&$urls) {
                $title = $blog->data_values->title ?? null;
                if (!$title) {
                    return;
                }
                $urls[] = [
                    'loc' => route('blog.details', [slug($title), $blog->id]),
                    'lastmod' => optional($blog->updated_at)->toAtomString() ?? now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ];
            });

            return $urls;
        });

        return Response::view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/*',
            'Disallow: /ticket',
            'Disallow: /ticket/*',
            'Disallow: /user',
            'Disallow: /user/*',
            'Disallow: /cron',
            'Disallow: /cron/*',
            'Disallow: /maintenance-mode',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return Response::make(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
