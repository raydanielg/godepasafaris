<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KilimanjaroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Illustrative starter itineraries only. Confirm live rates and inclusions with management.
        // Do not overwrite existing operator-managed packages when seeding a new development database.
        $packages = [
            [
                'title' => '6 Day Kilimanjaro Trekking Marangu Route',
                'route_name' => 'Marangu Route',
                'days' => 6,
                'price' => 0,
                'description' => 'The Marangu Route, also known as the "Coca-Cola" route, is the oldest and most established route on Kilimanjaro.',
                'rich_content' => '<p>The Marangu Route is iconic for being the only route that offers hut accommodation, meaning you don\'t have to sleep in tents. It is often considered the easiest path, but don\'t be fooled—the final summit push is still a significant challenge.</p>
                <p>Enjoy beautiful rainforests, alpine meadows, and the unique lunar landscape of the saddle between Mawenzi and Kibo peaks.</p>',
                'itinerary' => [
                    ['day' => 1, 'title' => 'Marangu Gate to Mandara Hut', 'description' => 'Trek through the lush rainforest to reach Mandara Hut at 2,700m.'],
                    ['day' => 2, 'title' => 'Mandara Hut to Horombo Hut', 'description' => 'Leave the forest and enter the moorland zone. Views of Mawenzi peak are spectacular.'],
                    ['day' => 3, 'title' => 'Acclimatisation at Horombo', 'description' => 'Stay at Horombo for an acclimatisation day; confirm the walk and overnight plan with your guide.'],
                    ['day' => 4, 'title' => 'Horombo Hut to Kibo Hut', 'description' => 'Crossing the "Saddle," a high-altitude desert between the two main peaks.'],
                    ['day' => 5, 'title' => 'Summit Day: Kibo Hut to Uhuru Peak', 'description' => 'If conditions and health permit, approach Uhuru Peak at 5,895 m, then descend towards Horombo.'],
                    ['day' => 6, 'title' => 'Horombo Hut to Marangu Gate', 'description' => 'Return downhill through the forest and exit at Marangu Gate.'],
                ],
                'inclusions' => [],
                'exclusions' => ['International flights', 'Tips for guides and porters', 'Personal trekking gear', 'Visa fees'],
                'image' => null,
            ],
            [
                'title' => '7 Day Kilimanjaro Trekking Machame Route',
                'route_name' => 'Machame Route',
                'days' => 7,
                'price' => 0,
                'description' => 'Known as the "Whiskey Route," Machame offers stunning scenery and better acclimatization.',
                'rich_content' => '<p>Machame passes through forest, heath and exposed high terrain. A longer itinerary allows more time to adjust, including a traverse to Lava Tower before sleeping lower at Barranco.</p>',
                'itinerary' => [
                    ['day' => 1, 'title' => 'Machame Gate to Machame Camp', 'description' => 'Beginning the climb in the rainforest.'],
                    ['day' => 2, 'title' => 'Machame Camp to Shira 2 Camp', 'description' => 'Steep climb onto the Shira Plateau.'],
                    ['day' => 3, 'title' => 'Shira 2 to Lava Tower to Barranco Camp', 'description' => 'Acclimatization day climbing to 4,600m then descending to sleep at 3,900m.'],
                    ['day' => 4, 'title' => 'Barranco Camp to Karanga Camp', 'description' => 'Conquering the famous Barranco Wall.'],
                    ['day' => 5, 'title' => 'Karanga Camp to Barafu Camp', 'description' => 'Preparation for the midnight summit push.'],
                    ['day' => 6, 'title' => 'Summit Day: Barafu to Uhuru Peak', 'description' => 'If conditions and health permit, approach Uhuru Peak, then descend towards Mweka Camp.'],
                    ['day' => 7, 'title' => 'Mweka Camp to Mweka Gate', 'description' => 'Final descent and celebration.'],
                ],
                'inclusions' => [],
                'exclusions' => ['Personal expenses', 'Travel insurance', 'Alcoholic beverages'],
                'image' => null,
            ],
        ];

        foreach ($packages as $pkg) {
            \App\Models\KilimanjaroPackage::firstOrCreate(
                ['slug' => Str::slug($pkg['title'])],
                [
                    'title' => $pkg['title'],
                    'route_name' => $pkg['route_name'],
                    'days' => $pkg['days'],
                    'price' => $pkg['price'],
                    'description' => $pkg['description'],
                    'rich_content' => $pkg['rich_content'],
                    'itinerary' => $pkg['itinerary'],
                    'inclusions' => $pkg['inclusions'],
                    'exclusions' => $pkg['exclusions'],
                    'image' => $pkg['image'],
                ]
            );
        }
    }
}
