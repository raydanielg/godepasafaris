<?php

/*
|--------------------------------------------------------------------------
| Tanzania Safari Circuits
|--------------------------------------------------------------------------
| These are practical tourism routes, rather than TANAPA administrative
| zones. The destination slug connects each place to its live CMS record.
| Photos for circuit headers and park cards use the corresponding active
| destination's local featured image; no remote stock fallback.
|--------------------------------------------------------------------------
*/

return [
    'northern' => [
        'slug' => 'northern',
        'region' => 'north',
        'name' => 'Northern Circuit',
        'tagline' => 'The Serengeti migration, Ngorongoro Crater, Tarangire elephants and Kilimanjaro in one classic Tanzania safari region',
        'seo_title' => 'Northern Tanzania Safari Circuit: Serengeti & Ngorongoro',
        'seo_description' => 'Plan a Northern Tanzania safari through Serengeti, Ngorongoro, Tarangire and Lake Manyara. Compare migration seasons, routes and Arusha departures.',
        'hero_slug' => 'serengeti-national-park',
        'accent' => '#8B4513',
        'overview' => [
            'Start in Arusha, where the northern Tanzania safari route leads through baobab country, the Rift Valley escarpment and the Ngorongoro Highlands toward the Serengeti. This is an excellent first safari for visitors who want varied wildlife habitats and a manageable route starting near Kilimanjaro International Airport (JRO).',
            'Give the Serengeti enough nights to explore the plains and position your route for the seasonal wildebeest migration. Ngorongoro Crater and Tarangire are rewarding additions, and Lake Manyara or Arusha National Park can suit shorter stays. Mkomazi and the northern lakes offer quieter extensions. A Kilimanjaro climb needs its own preparation and days; Zanzibar can be added after the safari.',
        ],
        'facts' => [
            'Best time' => 'June to October is a popular dry-season window. Southern Serengeti and Ndutu can be rewarding during the early-year calving season; migration movements vary with rainfall.',
            'Getting there' => 'Fly into Kilimanjaro International Airport (JRO), then transfer to Arusha. Discuss road travel or a domestic airstrip transfer for the Serengeti.',
            'Terrain' => 'Savannah, baobab woodland, volcanic crater, mountain forest and Rift Valley lakes.',
            'Ideal for' => 'First-time travelers, wildlife photography, families, migration-focused trips and safari-and-beach combinations.',
            'Typical trip' => 'Allow about 5–10 safari days; add days for trekking or the coast.',
        ],
        'wildlife' => ['Lion', 'Elephant', 'Leopard', 'Cheetah', 'Black rhino', 'Wildebeest and zebra', 'Flamingo', 'Giraffe'],
        'map' => ['lat' => -3.10, 'lng' => 35.70, 'zoom' => 7],
        'places' => [
            ['name' => 'Serengeti National Park', 'destination_slug' => 'serengeti-national-park', 'desc' => 'Explore vast plains, kopjes and river country on game drives in the Serengeti–Mara ecosystem. Route and wildlife concentrations change by season.'],
            ['name' => 'Ngorongoro Conservation Area', 'destination_slug' => 'ngorongoro-crater', 'desc' => 'Descend into the volcanic crater for diverse wildlife habitats, and discover the broader highland landscape shaped by conservation and Maasai pastoral traditions.'],
            ['name' => 'Tarangire National Park', 'destination_slug' => 'tarangire-national-park', 'desc' => 'Ancient baobabs, elephant herds and the Tarangire River make this a rewarding dry-season game-drive destination.'],
            ['name' => 'Lake Manyara National Park', 'destination_slug' => 'lake-manyara', 'desc' => 'Explore forest, Rift Valley shoreline and bird habitats. Wildlife and lake water levels change with the seasons.'],
            ['name' => 'Arusha National Park', 'destination_slug' => 'arusha-national-park', 'desc' => 'An accessible day trip from Arusha, with giraffes, forest, Momella Lakes and Mount Meru views. Walking routes require suitable guided arrangements.'],
            ['name' => 'Mount Kilimanjaro', 'destination_slug' => 'mount-kilimanjaro-national-park', 'desc' => 'Africa’s highest mountain at 5,895 metres. Plan a separate guided, multi-day trek with appropriate acclimatization.'],
            ['name' => 'Mkomazi National Park', 'destination_slug' => 'mkomazi-national-park', 'desc' => 'A quieter northeastern Tanzania extension with dry-country wildlife and important rhino and African wild dog conservation.'],
            ['name' => 'Mount Meru', 'destination_slug' => 'mount-meru', 'desc' => 'A rewarding multi-day mountain trek in Arusha National Park, with forest, crater-rim terrain and an optional acclimatization role before Kilimanjaro.'],
            ['name' => 'Olduvai Gorge', 'destination_slug' => 'olduvai-gorge', 'desc' => 'A significant paleoanthropological site near the Ngorongoro–Serengeti route, with opportunities to learn about early human history.'],
            ['name' => 'Lake Natron', 'destination_slug' => 'lake-natron', 'desc' => 'A distinctive alkaline lake and important lesser-flamingo breeding habitat; plan this remote extension around access, local conditions and respectful viewing.'],
        ],
        'faqs' => [
            ['q' => 'How many days do I need for a Northern Circuit safari?', 'a' => 'Five to seven days can cover selected northern parks; eight to ten days often allows a more relaxed Serengeti-focused route. Flight options, accommodation and your arrival day determine the best order.'],
            ['q' => 'Can I plan around the Great Migration?', 'a' => 'Yes, but the herds move with rainfall and grazing. Plan your month and camp region with your guide; river crossings and individual sightings cannot be guaranteed.'],
            ['q' => 'Can I combine a northern safari with Zanzibar?', 'a' => 'Yes. Compare domestic flights or road transfers and choose beach days separately from your safari, allowing practical time between destinations.'],
        ],
    ],

    'southern' => [
        'slug' => 'southern',
        'region' => 'south',
        'name' => 'Southern Circuit',
        'tagline' => 'Remote wilderness, Rufiji River boat safaris, Ruaha and the forested Southern Highlands',
        'seo_title' => 'Southern Tanzania Safari Circuit: Nyerere & Ruaha',
        'seo_description' => 'Compare Southern Tanzania safari routes: Nyerere, Ruaha, Mikumi and Udzungwa. Plan Rufiji boat safaris, game drives and transfers from Dar es Salaam.',
        'hero_slug' => 'nyerere-national-park',
        'accent' => '#556B2F',
        'overview' => [
            'Southern Tanzania suits travelers who prefer a slower wilderness itinerary. In Nyerere National Park, the Rufiji River and surrounding lakes add a different perspective to game drives. Ruaha is known for rocky hills, baobab woodland and wildlife along river systems. Both reward allowing enough nights at each camp rather than trying to see every park in one visit.',
            'Mikumi offers a more accessible road-based wildlife option, with Udzungwa forest hikes and Kitulo’s highland flower season as nature-focused extensions. Dar es Salaam is a useful starting point; regional flights can reduce travel time, while carefully planned road itineraries offer a different pace. Nyerere was established from part of the former Selous Game Reserve, which remains a distinct protected area.',
        ],
        'facts' => [
            'Best time' => 'June to October is a popular wildlife-viewing season. Green-season landscapes, birding and Kitulo wildflowers suit different priorities; some roads and camps vary seasonally.',
            'Getting there' => 'Start in Dar es Salaam (DAR). Check road and airstrip access for Nyerere, Ruaha and Mikumi against your dates; highland trips require additional travel time.',
            'Terrain' => 'Miombo woodland, river floodplains, rock formations, rainforest and highland grassland.',
            'Ideal for' => 'Return safari travelers, river safaris, guided walks, wildlife photography and nature-focused journeys.',
            'Typical trip' => 'Allow about 4–8 days for selected safari parks, or more for highland extensions.',
        ],
        'wildlife' => ['Elephant', 'Lion', 'African wild dog', 'Buffalo', 'Hippo', 'Crocodile', 'Kudu', 'Birdlife'],
        'map' => ['lat' => -8.0, 'lng' => 36.3, 'zoom' => 6],
        'places' => [
            ['name' => 'Nyerere National Park', 'destination_slug' => 'nyerere-national-park', 'desc' => 'Explore river and woodland landscapes with game drives and, where arranged, Rufiji River boat and guided walking safaris.'],
            ['name' => 'Ruaha National Park', 'destination_slug' => 'ruaha-national-park', 'desc' => 'A vast protected landscape of baobabs, rugged hills and river systems, with excellent elephant, predator and birding opportunities.'],
            ['name' => 'Mikumi National Park', 'destination_slug' => 'mikumi-national-park', 'desc' => 'Open Mkata floodplain habitats and comparatively accessible road travel from Dar es Salaam make Mikumi a practical short-safari option.'],
            ['name' => 'Udzungwa Mountains National Park', 'destination_slug' => 'udzungwa-mountains-national-park', 'desc' => 'Forest hiking, waterfalls and endemic wildlife in the Eastern Arc Mountains; choose a route suited to your fitness and local trail conditions.'],
            ['name' => 'Kitulo National Park', 'destination_slug' => 'kitulo-national-park', 'desc' => 'A highland botanical and walking destination with seasonal orchids and other wildflowers, best treated as a nature-focused extension.'],
            ['name' => 'Selous Game Reserve', 'destination_slug' => 'selous-game-reserve', 'desc' => 'A distinct conservation area after Nyerere National Park was established from part of the former reserve. Confirm the exact protected area, access and activity arrangements when planning.'],
        ],
        'faqs' => [
            ['q' => 'Is Nyerere National Park the same as Selous Game Reserve?', 'a' => 'Nyerere was created from part of the former Selous Game Reserve in 2019. They are now distinct protected areas. Your itinerary should name the actual destination, camp and permitted activities.'],
            ['q' => 'Can I see both Nyerere and Ruaha in one trip?', 'a' => 'Yes, with sufficient time and practical transfers. Discuss scheduled flights, airstrip connections and road conditions; a stay focused on one park can be better for a shorter trip.'],
            ['q' => 'Can I book boat and walking safaris?', 'a' => 'Nyerere is known for river safaris, and guided walks are possible in selected areas. Confirm current permissions, age restrictions, guide arrangements and water conditions before booking.'],
        ],
    ],

    'eastern' => [
        'slug' => 'eastern',
        'region' => 'east',
        'name' => 'Eastern Circuit',
        'tagline' => 'Tanzania’s Indian Ocean coast, Saadani wildlife, Swahili heritage and Zanzibar beaches',
        'seo_title' => 'Eastern Tanzania Circuit: Saadani, Coast & Zanzibar',
        'seo_description' => 'Plan a coastal Tanzania safari combining Saadani wildlife, Zanzibar, Stone Town and Swahili coastal towns. Compare seasons and transfers.',
        'hero_slug' => 'zanzibar',
        'accent' => '#1F6F78',
        'overview' => [
            'The eastern and coastal circuit connects a wildlife experience beside the Indian Ocean with the culture of Tanzania’s Swahili coast. Saadani National Park offers coastal savannah, Wami River habitats and access to a shoreline. Bagamoyo, Pangani and Tanga are different cultural stops worth considering when planning a mainland coastal journey.',
            'Zanzibar’s Stone Town, spice farms, tidal beaches and marine experiences make it a natural extension after mainland safari parks. Unguja is best explored by selecting a coast that suits your pace and activities. Check tides, weather, marine permits and boat availability before booking activities; coastal wildlife sightings and conditions are not guaranteed.',
        ],
        'facts' => [
            'Best time' => 'June to October and December to February are commonly popular beach-travel periods; weather, tides and sea conditions vary.',
            'Getting there' => 'Dar es Salaam (DAR) and Zanzibar (ZNZ) are useful arrival points. Compare ferries, domestic flights and mainland road transfers for the route you select.',
            'Terrain' => 'Indian Ocean beaches, coral reefs, mangroves, coastal savannah and river estuaries.',
            'Ideal for' => 'Safari-and-beach vacations, cultural journeys, honeymoons and snorkeling when conditions allow.',
            'Typical trip' => 'Allow about 3–7 days for selected coastal stops, or longer with a mainland safari.',
        ],
        'wildlife' => ['Elephant', 'Hippo', 'Crocodile', 'Coastal birds', 'Green turtle', 'Red colobus monkey', 'Reef fish'],
        'map' => ['lat' => -6.10, 'lng' => 39.00, 'zoom' => 8],
        'places' => [
            ['name' => 'Saadani National Park', 'destination_slug' => 'saadani-national-park', 'desc' => 'A protected wildlife landscape bordering the Indian Ocean, with game-drive opportunities and Wami River boat trips when conditions permit.'],
            ['name' => 'Zanzibar (Unguja)', 'destination_slug' => 'zanzibar', 'desc' => 'Discover Stone Town’s UNESCO-listed heritage, spice farms, beaches and marine life with tides, access and travel times in mind.'],
            ['name' => 'Bagamoyo', 'destination_slug' => 'bagamoyo', 'desc' => 'Explore historic coastal architecture, the town’s maritime trading history and the nearby Kaole ruins with local guidance.'],
            ['name' => 'Pangani', 'destination_slug' => 'pangani', 'desc' => 'A quiet coastal town with river-estuary landscapes, Swahili heritage and nearby beaches.'],
            ['name' => 'Tanga', 'destination_slug' => 'tanga', 'desc' => 'A northern coastal gateway to the Amboni Caves and surrounding coastal and cultural landscapes.'],
        ],
        'faqs' => [
            ['q' => 'How can I combine Saadani and Zanzibar?', 'a' => 'Select the mainland camp, coastal transfer and island accommodation first. Confirm actual ferry or flight schedules, airport transfers and travel times for your dates.'],
            ['q' => 'What can I do besides beach time in Zanzibar?', 'a' => 'Consider locally guided Stone Town walks, spice farm visits, Jozani Forest and marine trips. Each activity depends on the current conditions and permitted access.'],
            ['q' => 'When is a coastal safari best?', 'a' => 'Dry-season travel is often attractive for beach and wildlife itineraries. Wind, tides and seasonal rainfall may change marine and river activities, so plan flexibly.'],
        ],
    ],

    'western' => [
        'slug' => 'western',
        'region' => 'west',
        'name' => 'Western Circuit',
        'tagline' => 'Wild chimpanzee country, Lake Tanganyika, remote Katavi and optional Lake Victoria adventures',
        'seo_title' => 'Western Tanzania Safari Circuit: Mahale, Gombe & Katavi',
        'seo_description' => 'Discover Western Tanzania with Mahale and Gombe chimpanzee trekking, remote Katavi wildlife and a Lake Victoria extension. Plan access and seasons.',
        'hero_slug' => 'mahale-mountains-national-park',
        'accent' => '#6B6546',
        'overview' => [
            'Western Tanzania is a rewarding choice for travelers with time for remote landscapes beyond the classic road safari. Mahale Mountains and Gombe on Lake Tanganyika are known for guided chimpanzee trekking. Forest trails, boat travel and lake scenery make these destinations markedly different from the savannah parks of northern Tanzania.',
            'Katavi adds another type of wilderness, with floodplains, rivers and concentrations of wildlife around water in the dry season. It can be paired with Mahale when flights and other connections suit the itinerary. Gombe is commonly approached through Kigoma; Rubondo is a separate Lake Victoria extension in the northwest, not another stop on the same Lake Tanganyika transfer. Plan the route with sufficient travel days rather than assuming every park is connected by a short drive.',
        ],
        'facts' => [
            'Best time' => 'June to October is commonly chosen for dry-season game viewing in Katavi; forest trekking, lake travel and seasonal weather vary by location.',
            'Getting there' => 'Arrange regional flights, road transfers or scheduled boats around your actual camp and park. Confirm Kigoma and Lake Tanganyika connections for Gombe and Mahale; Rubondo requires separate Lake Victoria logistics.',
            'Terrain' => 'Forested mountain slopes, freshwater lakes, rugged shores, miombo woodland and broad floodplains.',
            'Ideal for' => 'Primate enthusiasts, return safari travelers, nature photography and longer remote-wilderness itineraries.',
            'Typical trip' => 'Allow about 5–10 days for a selected western route; additional transfers and extensions may require more time.',
        ],
        'wildlife' => ['Chimpanzees', 'Hippo', 'Elephant', 'Buffalo', 'Lion', 'Crocodile', 'Forest primates', 'Lake and forest birds'],
        'map' => ['lat' => -6.25, 'lng' => 30.75, 'zoom' => 6],
        'places' => [
            ['name' => 'Mahale Mountains National Park', 'destination_slug' => 'mahale-mountains-national-park', 'desc' => 'Guided chimpanzee trekking in forested mountains beside Lake Tanganyika, with lake and hiking experiences subject to weather and access.'],
            ['name' => 'Gombe Stream National Park', 'destination_slug' => 'gombe-stream-national-park', 'desc' => 'A compact forest park on Lake Tanganyika with a long history of chimpanzee research. Visits require guided trekking arrangements and practical boat transfers.'],
            ['name' => 'Katavi National Park', 'destination_slug' => 'katavi-national-park', 'desc' => 'Remote floodplain and miombo wilderness with opportunities to observe buffalo, elephants, hippos and predators, especially around dry-season water sources.'],
            ['name' => 'Rubondo Island National Park', 'destination_slug' => 'rubondo-island-national-park', 'reject_image' => 'safari-destinations/1QZLt9zFCR3iPiiEJ4CPF7TVNPraW6L5BlbCy4oJ.jpg', 'desc' => 'An optional northwest Tanzania extension on Lake Victoria, with forest, wetland and lake habitats. Plan this separate island journey around boat or airstrip connections.'],
        ],
        'faqs' => [
            ['q' => 'Which is better for chimpanzee trekking, Mahale or Gombe?', 'a' => 'Both offer distinct forest and lakeshore experiences. Choose based on your available days, transfer route, dates and trekking arrangements. Wild chimpanzee sightings cannot be guaranteed.'],
            ['q' => 'Can I combine Mahale and Katavi?', 'a' => 'Yes, when suitable transfer arrangements are available. Confirm regional flights, luggage requirements and camp schedules, and leave sufficient time for remote travel.'],
            ['q' => 'Is Rubondo Island part of the same Lake Tanganyika route?', 'a' => 'No. Rubondo lies on Lake Victoria in northwestern Tanzania. It can be added as a separate extension if your dates and transfer connections work.'],
        ],
    ],
];
