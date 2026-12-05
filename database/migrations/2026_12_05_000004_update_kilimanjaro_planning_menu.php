<?php

use App\Models\MenuSection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $sectionIds = DB::table('menu_sections')->where('nav_item', 'kilimanjaro')->select('id');

        DB::table('menu_links')
            ->whereIn('menu_section_id', $sectionIds)
            ->where('title', 'Success Calculator')
            ->whereIn('url', ['/kilimanjaro/calculator', '/kilimanjaro/success-calculator'])
            ->update([
                'title' => 'Route Planning',
                'url' => '/kilimanjaro/routes#planning',
                'description' => 'Questions to ask about each itinerary',
                'icon' => 'fa-map',
                'badge' => null,
                'badge_color' => 'secondary',
            ]);

        DB::table('menu_links')
            ->whereIn('menu_section_id', $sectionIds)
            ->where('title', 'Group Departures')
            ->whereIn('url', ['/kilimanjaro/group', '/kilimanjaro/group-departures'])
            ->where('badge', '$100 Deposit')
            ->update(['badge' => null]);

        MenuSection::flushMenuCache();
    }

    public function down(): void
    {
        // The comparison page remains the public destination for planning links.
    }
};
