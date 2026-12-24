<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuSection;
use App\Models\MenuLink;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Safari Mega Menu
        $safariSection = MenuSection::firstOrCreate(
            ['nav_item' => 'safari', 'title' => 'Tanzania Safari Guide'],
            [
                'description' => 'Discover the best wildlife experiences in Tanzania. From the Serengeti Great Migration to Ngorongoro Crater, our expert guides will take you on an unforgettable journey through Africa\'s most iconic national parks.',
                'image' => 'images/editorial/elephant-herd.jpg',
                'link_url' => '/safari',
                'link_text' => 'Explore All Safaris',
                'badge' => 'New Season',
                'badge_color' => 'success',
                'display_order' => 1,
            ]
        );

        $safariLinks = [
            ['title' => 'Serengeti National Park', 'url' => '/destinations/serengeti-national-park', 'icon' => 'fa-paw', 'description' => 'Witness the Great Migration', 'badge' => 'Popular', 'badge_color' => 'danger'],
            ['title' => 'Ngorongoro Crater', 'url' => '/destinations/ngorongoro-crater', 'icon' => 'fa-mountain', 'description' => 'World\'s largest inactive volcano', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Tarangire National Park', 'url' => '/destinations/tarangire-national-park', 'icon' => 'fa-tree', 'description' => 'Home to giant elephants', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Lake Manyara', 'url' => '/destinations/lake-manyara', 'icon' => 'fa-water', 'description' => 'Tree-climbing lions', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Selous Game Reserve', 'url' => '/destinations/selous-game-reserve', 'icon' => 'fa-binoculars', 'description' => 'Africa\'s largest game reserve', 'badge' => 'Wild', 'badge_color' => 'warning'],
            ['title' => 'Ruaha National Park', 'url' => '/destinations/ruaha-national-park', 'icon' => 'fa-safari', 'description' => 'Untouched wilderness', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Private Safari Tours', 'url' => '/safari-styles/private', 'icon' => 'fa-user-shield', 'description' => 'Exclusive experiences', 'badge' => 'VIP', 'badge_color' => 'warning'],
            ['title' => 'Group Safari Tours', 'url' => '/safari', 'icon' => 'fa-users', 'description' => 'Join fellow travelers', 'badge' => null, 'badge_color' => 'success'],
        ];

        foreach ($safariLinks as $index => $link) {
            MenuLink::firstOrCreate(
                ['menu_section_id' => $safariSection->id, 'title' => $link['title']],
                array_merge($link, ['display_order' => $index + 1])
            );
        }

        // Kilimanjaro Mega Menu
        $kiliSection = MenuSection::firstOrCreate(
            ['nav_item' => 'kilimanjaro', 'title' => 'Climbing Kilimanjaro Guide - 2026/2027'],
            [
                'description' => 'Compare Kilimanjaro routes and plan your climb with Go Deep Africa Safari.',
                'image' => 'images/logo/logo.png',
                'link_url' => '/kilimanjaro',
                'link_text' => 'Read Our Detailed Guide',
                'display_order' => 1,
            ]
        );

        $kiliLinks = [
            ['title' => 'Why We Set the Gold Standard', 'url' => '/kilimanjaro/why-us', 'icon' => 'fa-trophy', 'description' => 'How we plan and guide climbs', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Private Tours and Pricing', 'url' => '/kilimanjaro/private-tours', 'icon' => 'fa-tag', 'description' => 'Transparent pricing', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Group Departures', 'url' => '/kilimanjaro/group-departures', 'icon' => 'fa-users', 'description' => 'Join scheduled climbs', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Kilimanjaro Routes', 'url' => '/kilimanjaro/routes', 'icon' => 'fa-route', 'description' => 'Compare all routes', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Packing List', 'url' => '/kilimanjaro/packing-list', 'icon' => 'fa-suitcase', 'description' => 'Essential gear guide', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Route Planning', 'url' => '/kilimanjaro/routes#planning', 'icon' => 'fa-map', 'description' => 'Questions to ask about each itinerary', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Helpful Articles', 'url' => '/kilimanjaro/articles', 'icon' => 'fa-book', 'description' => 'Tips & insights', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Other Mountains', 'url' => '/kilimanjaro/other-mountains', 'icon' => 'fa-mountain', 'description' => 'Meru, Ol Doinyo Lengai', 'badge' => null, 'badge_color' => 'secondary'],
        ];

        foreach ($kiliLinks as $index => $link) {
            MenuLink::firstOrCreate(
                ['menu_section_id' => $kiliSection->id, 'title' => $link['title']],
                array_merge($link, ['display_order' => $index + 1])
            );
        }

        // Impact / Giving Back Mega Menu
        $impactSection = MenuSection::firstOrCreate(
            ['nav_item' => 'impact', 'title' => 'Giving Back to Tanzania'],
            [
                'description' => 'Explore ways to respect local communities, cultural heritage and wildlife while traveling in Tanzania.',
                'image' => 'images/editorial/savanna-sunset.jpg',
                'link_url' => '/impact',
                'link_text' => 'Responsible Travel',
                'badge' => 'Responsible Travel',
                'badge_color' => 'success',
                'display_order' => 1,
            ]
        );

        $impactLinks = [
            ['title' => 'Responsible Travel', 'url' => '/impact', 'icon' => 'fa-leaf', 'description' => 'Thoughtful travel in Tanzania', 'badge' => null, 'badge_color' => 'success'],
            ['title' => 'Contact Our Team', 'url' => '/contact', 'icon' => 'fa-envelope', 'description' => 'Ask about responsible experiences', 'badge' => null, 'badge_color' => 'secondary'],
        ];

        foreach ($impactLinks as $index => $link) {
            MenuLink::firstOrCreate(
                ['menu_section_id' => $impactSection->id, 'title' => $link['title']],
                array_merge($link, ['display_order' => $index + 1])
            );
        }

        // Destinations Mega Menu
        $destSection = MenuSection::firstOrCreate(
            ['nav_item' => 'destinations', 'title' => 'Explore Tanzania'],
            [
                'description' => 'From the endless plains of the Serengeti to the tropical beaches of Zanzibar, discover Tanzania\'s most breathtaking destinations with our expert local guides.',
                'image' => 'https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                'link_url' => '/destinations',
                'link_text' => 'View All Destinations',
                'badge' => '15+ Parks',
                'badge_color' => 'info',
                'display_order' => 1,
            ]
        );

        $destLinks = [
            ['title' => 'Northern Circuit', 'url' => '/destinations?region=north', 'icon' => 'fa-map', 'description' => 'Serengeti, Ngorongoro, Manyara', 'badge' => 'Popular', 'badge_color' => 'danger'],
            ['title' => 'Southern Circuit', 'url' => '/destinations?region=south', 'icon' => 'fa-compass', 'description' => 'Selous, Ruaha, Mikumi', 'badge' => 'Wild', 'badge_color' => 'warning'],
            ['title' => 'Western Circuit', 'url' => '/destinations?region=west', 'icon' => 'fa-leaf', 'description' => 'Gombe, Mahale, Katavi', 'badge' => 'Chimps', 'badge_color' => 'success'],
            ['title' => 'Zanzibar Island', 'url' => '/destinations/zanzibar', 'icon' => 'fa-umbrella-beach', 'description' => 'Beaches & Stone Town', 'badge' => 'Beach', 'badge_color' => 'info'],
            ['title' => 'Mount Kilimanjaro', 'url' => '/kilimanjaro', 'icon' => 'fa-mountain', 'description' => 'Africa\'s highest peak', 'badge' => '5,895m', 'badge_color' => 'primary'],
            ['title' => 'Mount Meru', 'url' => '/destinations/meru', 'icon' => 'fa-hiking', 'description' => 'Kilimanjaro\'s sister', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Cultural Tours', 'url' => '/safari-styles/cultural', 'icon' => 'fa-users', 'description' => 'Maasai & local tribes', 'badge' => null, 'badge_color' => 'secondary'],
            ['title' => 'Photographic Safaris', 'url' => '/safari-styles/photographic', 'icon' => 'fa-camera', 'description' => 'For photography lovers', 'badge' => 'Best Shots', 'badge_color' => 'info'],
        ];

        foreach ($destLinks as $index => $link) {
            MenuLink::firstOrCreate(
                ['menu_section_id' => $destSection->id, 'title' => $link['title']],
                array_merge($link, ['display_order' => $index + 1])
            );
        }
    }
}
