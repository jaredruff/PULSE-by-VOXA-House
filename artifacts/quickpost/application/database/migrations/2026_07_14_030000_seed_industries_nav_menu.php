<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the primary nav and footer quick links for the Industries update.
 *
 * What this does:
 *  - Ensures the six core header menu items exist in menu_items
 *    (Home, Features, Industries, Pricing, FAQ, Blog)
 *  - Resets the header_menu pivot to exactly those six in the correct order
 *  - Adds Contact to quick_links (footer) if not already there
 *
 * Idempotent: safe to run multiple times; uses upsert-style lookups by url+link_type.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Desired header nav items in display order
        $navItems = [
            ['title' => 'Home',       'url' => '/',          'link_type' => 3],
            ['title' => 'Features',   'url' => 'features',   'link_type' => 3],
            ['title' => 'Industries', 'url' => 'industries', 'link_type' => 3],
            ['title' => 'Pricing',    'url' => 'pricing',    'link_type' => 3],
            ['title' => 'FAQ',        'url' => 'faq',        'link_type' => 3],
            ['title' => 'Blog',       'url' => 'blog',       'link_type' => 3],
        ];

        $headerId = DB::table('menus')->where('code', 'header_menu')->value('id');
        $quickId  = DB::table('menus')->where('code', 'quick_links')->value('id');

        if (! $headerId) {
            return; // menus table not seeded yet — skip
        }

        // Resolve or create each nav menu_item
        $menuItemIds = [];
        foreach ($navItems as $item) {
            $existing = DB::table('menu_items')
                ->where('url', $item['url'])
                ->where('link_type', $item['link_type'])
                ->value('id');

            if ($existing) {
                $menuItemIds[] = $existing;
            } else {
                $menuItemIds[] = DB::table('menu_items')->insertGetId(
                    array_merge($item, [
                        'page_id'    => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])
                );
            }
        }

        // Replace header_menu pivot rows with the ordered list
        DB::table('menu_menu_items')->where('menu_id', $headerId)->delete();
        foreach ($menuItemIds as $miId) {
            DB::table('menu_menu_items')->insert([
                'menu_id'      => $headerId,
                'menu_item_id' => $miId,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }

        // Add Contact to footer quick_links if not already present
        if ($quickId) {
            $contactId = DB::table('menu_items')
                ->where('url', 'contact')
                ->where('link_type', 3)
                ->value('id');

            if (! $contactId) {
                $contactId = DB::table('menu_items')->insertGetId([
                    'title'      => 'Contact',
                    'url'        => 'contact',
                    'link_type'  => 3,
                    'page_id'    => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $alreadyLinked = DB::table('menu_menu_items')
                ->where('menu_id', $quickId)
                ->where('menu_item_id', $contactId)
                ->exists();

            if (! $alreadyLinked) {
                DB::table('menu_menu_items')->insert([
                    'menu_id'      => $quickId,
                    'menu_item_id' => $contactId,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left blank — reverting a nav seed is destructive and manual.
    }
};
