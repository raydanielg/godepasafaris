<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('menu_sections')
            ->where('nav_item', 'kilimanjaro')
            ->where('description', 'A comprehensive guide to climbing Kilimanjaro by Go Deep Africa Safari experts. Based on insights from over 8,000 expeditions across all routes, it covers important updates for the 2026 season.')
            ->update(['description' => 'Compare Kilimanjaro routes and plan your climb with Go Deep Africa Safari.']);

        DB::table('menu_sections')
            ->where('nav_item', 'kilimanjaro')
            ->where('badge', '52 Reasons')
            ->update(['badge' => null]);

        DB::table('menu_links')
            ->where('url', '/kilimanjaro/why-us')
            ->where('description', '52 reasons to choose us')
            ->where('badge', '52 Reasons')
            ->update(['description' => 'How we plan and guide climbs', 'badge' => null]);
    }

    public function down(): void
    {
        // Keep the corrected public copy on rollback.
    }
};
