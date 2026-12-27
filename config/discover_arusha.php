<?php

// Editable guide defaults; media and text overrides are stored in SiteSetting.
return json_decode(<<<'JSON'
{
    "text_fields": {
        "hero_title": {
            "label": "Main page title",
            "group": "Page and blog introduction",
            "default": "Discover Arusha",
            "max": 120
        },
        "hero_subtitle": {
            "label": "Main page subtitle",
            "group": "Page and blog introduction",
            "default": "Local Experiences & Day Trips",
            "max": 120
        },
        "hero_eyebrow": {
            "label": "Hero topic label",
            "group": "Page and blog introduction",
            "default": "Northern Tanzania · AFCON 2027 travel",
            "max": 120
        },
        "hero_lead": {
            "label": "Hero introduction",
            "group": "Page and blog introduction",
            "default": "Planning a Tanzania safari stopover or a free day between travel commitments? Explore city markets, a coffee tour and waterfalls, Arusha National Park or Chemka springs. Choose your own pace before a safari, Kilimanjaro trek or confirmed football plans.",
            "max": 500
        },
        "hero_caption": {
            "label": "Hero photo attribution",
            "group": "Page and blog introduction",
            "default": "Original travel imagery: local craftsmanship and regional waterfall scenery.",
            "max": 300
        },
        "feature_summary": {
            "label": "Blog card summary",
            "group": "Page and blog introduction",
            "default": "Find things to do in Arusha, Tanzania: city markets, local coffee and waterfall tours, an Arusha National Park day safari, and Chemka springs. Compare seven one- or two-day itineraries, an interactive planning map and independent 2027 football-season travel advice.",
            "max": 600
        },
        "seo_description": {
            "label": "Search description",
            "group": "Page and blog introduction",
            "default": "Plan Arusha day trips in Tanzania: Arusha National Park safari, coffee and waterfall tours, markets and Chemka springs. One- and two-day itineraries.",
            "max": 160
        },
        "intro_heading_1": {
            "label": "Heading 1",
            "group": "Arusha introduction",
            "default": "More than the gateway to safari.",
            "max": 180
        },
        "intro_paragraph_1": {
            "label": "Section label 1",
            "group": "Arusha introduction",
            "default": "Meet the city beneath Mount Meru",
            "max": 1000
        },
        "intro_paragraph_2": {
            "label": "Paragraph 2",
            "group": "Arusha introduction",
            "default": "Arusha is where northern Tanzania's mountain landscapes, working markets and rich cultural traditions meet. The historic Old German Boma now houses the National Natural History Museum, founded in 1987. In 1967, the Arusha Declaration set out Tanzania's vision of socialism and self-reliance, remembered today in the Arusha Declaration Museum. The city's regional role continues as headquarters of the East African Community, whose founding treaty was signed here in 1999.",
            "max": 1000
        },
        "intro_paragraph_3": {
            "label": "Paragraph 3",
            "group": "Arusha introduction",
            "default": "Spend a morning exploring local life, sit down in one of the city's coffee shops, learn about craftsmanship, or take the road to the foothills for a waterfall walk. Whether you are visiting for football, holiday or an onward safari, the city rewards visitors who take their time.",
            "max": 1000
        },
        "intro_credit": {
            "label": "Photo credit or caption",
            "group": "Arusha introduction",
            "default": "Original photographs from a local craft collection.",
            "max": 300
        },
        "stadium_heading": {
            "label": "Landmark heading",
            "group": "Football and stadium",
            "default": "Samia Suluhu Hassan Stadium",
            "max": 180
        },
        "stadium_intro": {
            "label": "Landmark introduction",
            "group": "Football and stadium",
            "default": "A new landmark is taking shape in Arusha's Olomoti area. The planned 30,000-seat venue draws its architectural inspiration from tanzanite and Mount Kilimanjaro. CAF has included the site in its inspection programme in preparation for AFCON 2027.",
            "max": 1000
        },
        "stadium_travel": {
            "label": "Free-day recommendation",
            "group": "Football and stadium",
            "default": "Between your football commitments, discover the city, try a local coffee shop or escape to the surrounding countryside.",
            "max": 1000
        },
        "experience_9_heading_1": {
            "label": "Heading 1",
            "group": "Experience 9: Artisans and museums",
            "default": "Artisans, museums & tanzanite",
            "max": 180
        },
        "experience_9_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 9: Artisans and museums",
            "default": "Visit the Shanga artisan workshop, the National Natural History Museum, Arusha Declaration Museum or Tanzanite Experience. Choose what interests you.",
            "max": 1000
        },
        "experience_9_paragraph_2": {
            "label": "Photo note 2",
            "group": "Experience 9: Artisans and museums",
            "default": "Photo: original local craft collection.",
            "max": 1000
        },
        "experience_9_badge": {
            "label": "Location / activity label",
            "group": "Experience 9: Artisans and museums",
            "default": "Arusha city · Art & history",
            "max": 150
        },
        "experience_8_heading_1": {
            "label": "Heading 1",
            "group": "Experience 8: Lake Duluti",
            "default": "Lake Duluti & Tengeru",
            "max": 180
        },
        "experience_8_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 8: Lake Duluti",
            "default": "This crater lake is a nature escape close to Arusha. Enjoy a forest walk and birdwatching, or ask about canoeing with appropriate supervision and equipment.",
            "max": 1000
        },
        "experience_8_badge": {
            "label": "Location / activity label",
            "group": "Experience 8: Lake Duluti",
            "default": "Tengeru · Meru District",
            "max": 150
        },
        "experience_7_heading_1": {
            "label": "Heading 1",
            "group": "Experience 7: Chemka springs",
            "default": "Chemka (Kikuletwa) Hot Springs",
            "max": 180
        },
        "experience_7_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 7: Chemka springs",
            "default": "Enjoy a quiet visit to this tree-shaded pool between Arusha and Moshi. The water is warm, not steaming; depths vary. Swim only when appropriate and follow safety guidance.",
            "max": 1000
        },
        "experience_7_badge": {
            "label": "Location / activity label",
            "group": "Experience 7: Chemka springs",
            "default": "Rundugai · Kilimanjaro region",
            "max": 150
        },
        "experience_6_heading_1": {
            "label": "Heading 1",
            "group": "Experience 6: Materuni",
            "default": "Materuni waterfalls & Chagga coffee tour",
            "max": 180
        },
        "experience_6_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 6: Materuni",
            "default": "In the Kilimanjaro region, walk through farms and foothills toward the waterfall, then discover traditional coffee-making with a local host.",
            "max": 1000
        },
        "experience_6_paragraph_2": {
            "label": "Photo note 2",
            "group": "Experience 6: Materuni",
            "default": "Regional forest and waterfall imagery; exact site not identified.",
            "max": 1000
        },
        "experience_6_badge": {
            "label": "Location / activity label",
            "group": "Experience 6: Materuni",
            "default": "Near Moshi · Full-day excursion",
            "max": 150
        },
        "experience_5_heading_1": {
            "label": "Heading 1",
            "group": "Experience 5: Arusha National Park",
            "default": "Arusha National Park day safari",
            "max": 180
        },
        "experience_5_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 5: Arusha National Park",
            "default": "Enjoy game drives through forest, volcanic scenery and the Momella Lakes. Look for giraffes, zebras, colobus monkeys and waterbirds; sightings are never guaranteed. Ranger-led walks and canoeing require advance arrangements and park approval.",
            "max": 1000
        },
        "experience_5_paragraph_2": {
            "label": "Photo note 2",
            "group": "Experience 5: Arusha National Park",
            "default": "Northern Tanzania wildlife imagery; sightings vary.",
            "max": 1000
        },
        "experience_5_badge": {
            "label": "Location / activity label",
            "group": "Experience 5: Arusha National Park",
            "default": "Arusha National Park · Wildlife",
            "max": 150
        },
        "experience_4_heading_1": {
            "label": "Heading 1",
            "group": "Experience 4: Mount Meru waterfalls",
            "default": "Napuru / Themi waterfalls",
            "max": 180
        },
        "experience_4_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 4: Mount Meru waterfalls",
            "default": "Trade city streets for forest trails and flowing water. Your guide confirms access and terrain; expect potentially slippery paths.",
            "max": 1000
        },
        "experience_4_paragraph_2": {
            "label": "Photo note 2",
            "group": "Experience 4: Mount Meru waterfalls",
            "default": "Waterfall imagery is illustrative of regional scenery; exact site not identified.",
            "max": 1000
        },
        "experience_4_badge": {
            "label": "Location / activity label",
            "group": "Experience 4: Mount Meru waterfalls",
            "default": "Mount Meru foothills · Walking",
            "max": 150
        },
        "experience_3_heading_1": {
            "label": "Heading 1",
            "group": "Experience 3: Coffee",
            "default": "Arusha coffee tours & local cafés",
            "max": 180
        },
        "experience_3_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 3: Coffee",
            "default": "Relax with freshly brewed coffee in an Arusha café, or request a hosted Tengeru farm visit to discover roasting, grinding and brewing. Add local lunch.",
            "max": 1000
        },
        "experience_3_badge": {
            "label": "Location / activity label",
            "group": "Experience 3: Coffee",
            "default": "Arusha city & Tengeru · Food",
            "max": 150
        },
        "experience_2_heading_1": {
            "label": "Heading 1",
            "group": "Experience 2: Markets",
            "default": "Maasai Market & Soko Kuu",
            "max": 180
        },
        "experience_2_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 2: Markets",
            "default": "Browse crafts and fabrics at the Maasai Market, then get to know local produce and everyday trading at the Central Market. Shopping is optional.",
            "max": 1000
        },
        "experience_2_paragraph_2": {
            "label": "Photo note 2",
            "group": "Experience 2: Markets",
            "default": "Photo: regional craft collection, exact shop not identified.",
            "max": 1000
        },
        "experience_2_badge": {
            "label": "Location / activity label",
            "group": "Experience 2: Markets",
            "default": "Arusha city · Shopping",
            "max": 150
        },
        "experience_1_heading_1": {
            "label": "Heading 1",
            "group": "Experience 1: Cultural Heritage Centre",
            "default": "Cultural Heritage Centre",
            "max": 180
        },
        "experience_1_paragraph_1": {
            "label": "Paragraph 1",
            "group": "Experience 1: Cultural Heritage Centre",
            "default": "Discover African artwork, sculptural forms, carvings, paintings, gemstones and contemporary craftsmanship. Guided experiences may be arranged.",
            "max": 1000
        },
        "experience_1_badge": {
            "label": "Location / activity label",
            "group": "Experience 1: Cultural Heritage Centre",
            "default": "Arusha city · Culture",
            "max": 150
        },
        "gallery_heading_1": {
            "label": "Heading 1",
            "group": "Craft gallery",
            "default": "Made with patience, carried with memories.",
            "max": 180
        },
        "gallery_paragraph_1": {
            "label": "Section label 1",
            "group": "Craft gallery",
            "default": "From the local craft collection",
            "max": 1000
        },
        "gallery_paragraph_2": {
            "label": "Paragraph 2",
            "group": "Craft gallery",
            "default": "Explore intricate beadwork, natural wood, carved figures and woven objects. Ask local sellers about provenance and appropriate purchasing documentation.",
            "max": 1000
        },
        "gallery_paragraph_3": {
            "label": "Photo note 3",
            "group": "Craft gallery",
            "default": "Original regional craft photographs; exact shop and makers are not identified.",
            "max": 1000
        },
        "gallery_caption_1": {
            "label": "Gallery caption 1",
            "group": "Craft gallery",
            "default": "Carved wildlife figures",
            "max": 300
        },
        "gallery_caption_2": {
            "label": "Gallery caption 2",
            "group": "Craft gallery",
            "default": "Wooden bowls and cups",
            "max": 300
        },
        "gallery_caption_3": {
            "label": "Gallery caption 3",
            "group": "Craft gallery",
            "default": "Jewelry and accessories",
            "max": 300
        },
        "package_heading_1": {
            "label": "Heading 1",
            "group": "Day-trip planner",
            "default": "Compare Arusha day trips: one or two days",
            "max": 180
        },
        "package_paragraph_1": {
            "label": "Section label 1",
            "group": "Day-trip planner",
            "default": "Choose your day",
            "max": 1000
        },
        "package_paragraph_2": {
            "label": "Paragraph 2",
            "group": "Day-trip planner",
            "default": "Choose a suggested itinerary, then personalize it with your local guide. We will confirm available experiences, travel times and a written quote.",
            "max": 1000
        },
        "map_heading_1": {
            "label": "Heading 1",
            "group": "Planning map",
            "default": "From Arusha to the foothills",
            "max": 180
        },
        "map_paragraph_1": {
            "label": "Section label 1",
            "group": "Planning map",
            "default": "Understand the geography",
            "max": 1000
        },
        "map_paragraph_2": {
            "label": "Paragraph 2",
            "group": "Planning map",
            "default": "An illustrative planning map, not a navigation tool. Select a region to see what fits naturally in a day.",
            "max": 1000
        },
        "stay_heading_1": {
            "label": "Heading 1",
            "group": "Accommodation",
            "default": "Make Arusha your base.",
            "max": 180
        },
        "stay_heading_2": {
            "label": "Heading 2",
            "group": "Accommodation",
            "default": "Simple & convenient",
            "max": 180
        },
        "stay_heading_3": {
            "label": "Heading 3",
            "group": "Accommodation",
            "default": "Comfort & convenience",
            "max": 180
        },
        "stay_heading_4": {
            "label": "Heading 4",
            "group": "Accommodation",
            "default": "More room to unwind",
            "max": 180
        },
        "stay_paragraph_1": {
            "label": "Section label 1",
            "group": "Accommodation",
            "default": "Sleep well between experiences",
            "max": 1000
        },
        "stay_paragraph_2": {
            "label": "Paragraph 2",
            "group": "Accommodation",
            "default": "Tell us your priorities and budget. We recommend available properties and meal plans in your written quotation; no property is reserved until booking is confirmed.",
            "max": 1000
        },
        "stay_paragraph_3": {
            "label": "Paragraph 3",
            "group": "Accommodation",
            "default": "Guesthouses and city hotels, easy access to markets and cafés. Ask about breakfast and room arrangements.",
            "max": 1000
        },
        "stay_paragraph_4": {
            "label": "Paragraph 4",
            "group": "Accommodation",
            "default": "Comfortable hotels and lodges with suitable facilities to rest after a day exploring the city or park.",
            "max": 1000
        },
        "stay_paragraph_5": {
            "label": "Paragraph 5",
            "group": "Accommodation",
            "default": "Premium lodges and boutique properties, flexible routing and private transport where available.",
            "max": 1000
        },
        "transport_heading_1": {
            "label": "Heading 1",
            "group": "Getting there / quote information",
            "default": "Getting here and getting around",
            "max": 180
        },
        "transport_heading_2": {
            "label": "Heading 2",
            "group": "Getting there / quote information",
            "default": "What your quote may include",
            "max": 180
        },
        "transport_paragraph_1": {
            "label": "Section label 1",
            "group": "Getting there / quote information",
            "default": "Travel with confidence",
            "max": 1000
        },
        "transport_paragraph_2": {
            "label": "Paragraph 2",
            "group": "Getting there / quote information",
            "default": "Kilimanjaro International Airport (JRO) is useful for international arrivals; Arusha Airport (ARK) serves domestic connections. After a long flight from the United States, allow time to rest before strenuous walks or a long game drive. Share your actual arrival, pickup location and onward commitments; rural roads, traffic and park gates can affect transfers.",
            "max": 1000
        },
        "transport_paragraph_3": {
            "label": "Paragraph 3",
            "group": "Getting there / quote information",
            "default": "Unless expressly listed, flights, visas, insurance, football tickets, match transfers, personal purchases, tips and optional activities are excluded. Request an itemized quote in your preferred currency, such as US dollars (USD), and confirm whether rates are per person or for your group. Park fees and supplier prices vary with dates; confirm the current terms before paying.",
            "max": 1000
        },
        "faq_6_question": {
            "label": "Question 6",
            "group": "FAQ",
            "default": "Can I change my travel dates if football plans change?",
            "max": 250
        },
        "faq_6_answer": {
            "label": "Answer 6",
            "group": "FAQ",
            "default": "Contact us with your confirmed change. We can review the options available, subject to accommodation and supplier conditions and agreed booking terms.",
            "max": 1000
        },
        "faq_5_question": {
            "label": "Question 5",
            "group": "FAQ",
            "default": "How much does a trip cost?",
            "max": 250
        },
        "faq_5_answer": {
            "label": "Answer 5",
            "group": "FAQ",
            "default": "Rates vary with dates, party size, vehicle, guide, activities, park entry and accommodation. Ask for an itemized quote in your preferred currency, including USD if useful, and check whether each amount is per person or per group. Only a written quote confirms what is included.",
            "max": 1000
        },
        "faq_4_question": {
            "label": "Question 4",
            "group": "FAQ",
            "default": "Do I need experience for a waterfall walk or swim?",
            "max": 250
        },
        "faq_4_answer": {
            "label": "Answer 4",
            "group": "FAQ",
            "default": "Trails may be slippery and pools can be deep. Tell us your mobility and swimming abilities; follow local safety guidance and arrange appropriate equipment. Activities depend on conditions.",
            "max": 1000
        },
        "faq_3_question": {
            "label": "Question 3",
            "group": "FAQ",
            "default": "Are Chemka and Materuni in Arusha city?",
            "max": 250
        },
        "faq_3_answer": {
            "label": "Answer 3",
            "group": "FAQ",
            "default": "No. Both are in the wider Kilimanjaro region. Chemka is near Rundugai between Arusha and Moshi; Materuni is near Moshi in the foothills of Kilimanjaro. Allow extra transfer time.",
            "max": 1000
        },
        "faq_2_question": {
            "label": "Question 2",
            "group": "FAQ",
            "default": "What can I see in a single day?",
            "max": 250
        },
        "faq_2_answer": {
            "label": "Answer 2",
            "group": "FAQ",
            "default": "Choose city culture, a full-day Arusha National Park safari, a Mount Meru-area nature and coffee day or a longer Kilimanjaro-region excursion such as Materuni waterfall or Chemka springs. The best choice depends on your travel time, walking comfort and confirmed availability.",
            "max": 1000
        },
        "plan_city_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Arusha City & Culture",
            "max": 150
        },
        "plan_city_sub": {
            "label": "Short label",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Markets, art and coffee",
            "max": 150
        },
        "plan_city_desc": {
            "label": "Introduction",
            "group": "Itinerary: Arusha City & Culture",
            "default": "A flexible city day for culture lovers and football travellers with a shorter free window.",
            "max": 1000
        },
        "plan_city_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Morning",
            "max": 180
        },
        "plan_city_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Meet at the agreed pick-up point. Explore Clock Tower, Soko Kuu and Maasai Market with your local guide.",
            "max": 1000
        },
        "plan_city_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Midday",
            "max": 180
        },
        "plan_city_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Take time for local lunch and coffee at a café.",
            "max": 1000
        },
        "plan_city_step_2_title": {
            "label": "Step 3 heading",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Afternoon",
            "max": 180
        },
        "plan_city_step_2_body": {
            "label": "Step 3 text",
            "group": "Itinerary: Arusha City & Culture",
            "default": "Visit Cultural Heritage Centre; choose a museum or artisan workshop if opening times and pace allow. Return to Arusha.",
            "max": 1000
        },
        "plan_safari_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Arusha National Park Day Safari",
            "max": 150
        },
        "plan_safari_sub": {
            "label": "Short label",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Game drive & scenic views",
            "max": 150
        },
        "plan_safari_desc": {
            "label": "Introduction",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "A full day for first-time safari visitors, photographers and wildlife lovers.",
            "max": 1000
        },
        "plan_safari_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Morning",
            "max": 180
        },
        "plan_safari_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Transfer from Arusha to the park; explore game-drive routes and volcanic landscapes.",
            "max": 1000
        },
        "plan_safari_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Midday",
            "max": 180
        },
        "plan_safari_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Stop for a packed meal at the approved location if included.",
            "max": 1000
        },
        "plan_safari_step_2_title": {
            "label": "Step 3 heading",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Afternoon",
            "max": 180
        },
        "plan_safari_step_2_body": {
            "label": "Step 3 text",
            "group": "Itinerary: Arusha National Park Safari",
            "default": "Explore Momella Lakes or approved viewpoints; ranger walk or canoe only where pre-arranged. Return to Arusha.",
            "max": 1000
        },
        "plan_water_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Meru Foothills & Coffee",
            "max": 150
        },
        "plan_water_sub": {
            "label": "Short label",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Nature, waterfall or lake",
            "max": 150
        },
        "plan_water_desc": {
            "label": "Introduction",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "A nature-inspired day close to Arusha, with route and pace adapted to the group.",
            "max": 1000
        },
        "plan_water_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Morning",
            "max": 180
        },
        "plan_water_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Choose a guided Lake Duluti walk or a Napuru/Themi waterfall outing depending on conditions.",
            "max": 1000
        },
        "plan_water_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Midday",
            "max": 180
        },
        "plan_water_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Arrange a local meal or café break.",
            "max": 1000
        },
        "plan_water_step_2_title": {
            "label": "Step 3 heading",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Afternoon",
            "max": 180
        },
        "plan_water_step_2_body": {
            "label": "Step 3 text",
            "group": "Itinerary: Meru Foothills & Coffee",
            "default": "Learn about coffee with a Tengeru host if available; return to your accommodation.",
            "max": 1000
        },
        "plan_materuni_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Materuni Waterfalls & Coffee Tour",
            "max": 150
        },
        "plan_materuni_sub": {
            "label": "Short label",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Kilimanjaro region",
            "max": 150
        },
        "plan_materuni_desc": {
            "label": "Introduction",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "A longer drive towards Moshi, with a guided walk and a coffee experience.",
            "max": 1000
        },
        "plan_materuni_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Early morning",
            "max": 180
        },
        "plan_materuni_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Depart Arusha for Materuni village near Moshi.",
            "max": 1000
        },
        "plan_materuni_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Midday",
            "max": 180
        },
        "plan_materuni_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Explore the waterfall trail; enjoy a hosted meal and coffee session if agreed.",
            "max": 1000
        },
        "plan_materuni_step_2_title": {
            "label": "Step 3 heading",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Afternoon",
            "max": 180
        },
        "plan_materuni_step_2_body": {
            "label": "Step 3 text",
            "group": "Itinerary: Materuni Waterfall & Coffee",
            "default": "Return to Arusha, allowing sufficient driving time. Not suitable for a short matchday break.",
            "max": 1000
        },
        "plan_springs_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Chemka Springs Retreat",
            "max": 150
        },
        "plan_springs_sub": {
            "label": "Short label",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Natural pool near Rundugai",
            "max": 150
        },
        "plan_springs_desc": {
            "label": "Introduction",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "A full-day outing east of Arusha, with time by the shaded natural pool.",
            "max": 1000
        },
        "plan_springs_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Morning",
            "max": 180
        },
        "plan_springs_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Travel to Chemka / Kikuletwa near Rundugai by suitable vehicle.",
            "max": 1000
        },
        "plan_springs_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Midday",
            "max": 180
        },
        "plan_springs_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Enjoy a relaxed visit; swim only if appropriate and site rules permit. Request a picnic or meal.",
            "max": 1000
        },
        "plan_springs_step_2_title": {
            "label": "Step 3 heading",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Afternoon",
            "max": 180
        },
        "plan_springs_step_2_body": {
            "label": "Step 3 text",
            "group": "Itinerary: Chemka Springs Retreat",
            "default": "Return to Arusha with time for onward plans.",
            "max": 1000
        },
        "plan_heritage_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Arusha Heritage & Wildlife",
            "max": 150
        },
        "plan_heritage_sub": {
            "label": "Short label",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Two days · one overnight",
            "max": 150
        },
        "plan_heritage_desc": {
            "label": "Introduction",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Pair Arusha’s thriving culture with a classic northern Tanzania game drive.",
            "max": 1000
        },
        "plan_heritage_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Day 1 · Arusha city",
            "max": 180
        },
        "plan_heritage_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Clock Tower, markets, coffee and Cultural Heritage Centre. Optional museum or artisan workshop. Overnight in Arusha, accommodation by agreement.",
            "max": 1000
        },
        "plan_heritage_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Day 2 · Arusha National Park",
            "max": 180
        },
        "plan_heritage_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Arusha Heritage & Wildlife",
            "default": "Morning and afternoon game drive including scenic viewpoints and Momella Lakes where permitted. Return to Arusha, or transfer onward if timings allow.",
            "max": 1000
        },
        "plan_foothills_name": {
            "label": "Itinerary name",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "Arusha & Kilimanjaro Foothills",
            "max": 150
        },
        "plan_foothills_sub": {
            "label": "Short label",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "Two days · one overnight",
            "max": 150
        },
        "plan_foothills_desc": {
            "label": "Introduction",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "A cultural introduction and a scenic full day in the Kilimanjaro region.",
            "max": 1000
        },
        "plan_foothills_step_0_title": {
            "label": "Step 1 heading",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "Day 1 · Arusha culture",
            "max": 180
        },
        "plan_foothills_step_0_body": {
            "label": "Step 1 text",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "Explore markets, art, museums, coffee shops and local food. Overnight in Arusha.",
            "max": 1000
        },
        "plan_foothills_step_1_title": {
            "label": "Step 2 heading",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "Day 2 · Regional nature escape",
            "max": 180
        },
        "plan_foothills_step_1_body": {
            "label": "Step 2 text",
            "group": "Itinerary: Arusha & Kilimanjaro Foothills",
            "default": "Choose Materuni waterfall and coffee near Moshi or Chemka springs near Rundugai. One full-day destination, not both; return to Arusha or arrange onward transfer.",
            "max": 1000
        },
        "seo_title": {
            "label": "Search page title",
            "group": "Page and blog introduction",
            "default": "Arusha Day Trips & Things to Do in Tanzania",
            "max": 60
        },
        "experiences_eyebrow": {
            "label": "Experience section label",
            "group": "Experience finder",
            "default": "Explore by experience",
            "max": 120
        },
        "experiences_heading": {
            "label": "Experience section heading",
            "group": "Experience finder",
            "default": "Things to do in Arusha, Tanzania",
            "max": 180
        },
        "experiences_intro": {
            "label": "Experience section introduction",
            "group": "Experience finder",
            "default": "Start with city culture, coffee farms, waterfalls or a day safari. Each experience depends on actual openings, transport, local conditions and activity arrangements.",
            "max": 1000
        },
        "quick_heading": {
            "label": "Travel decision heading",
            "group": "Quick trip advice",
            "default": "Which Arusha day trip is right for you?",
            "max": 180
        },
        "quick_intro": {
            "label": "Travel decision overview",
            "group": "Quick trip advice",
            "default": "Arusha is a practical stop before or after a Tanzania safari. Choose a short city visit when time is limited, a dedicated nature or wildlife outing when you have a full free day, or a two-day combination if you want to explore at a slower pace.",
            "max": 1000
        },
        "quick_city": {
            "label": "Short stopover advice",
            "group": "Quick trip advice",
            "default": "Short stopover or arrival day: explore Arusha markets, local art and coffee shops rather than squeeze in a distant excursion. Adjust the start and finish to your hotel and flight.",
            "max": 1000
        },
        "quick_wildlife": {
            "label": "Wildlife day advice",
            "group": "Quick trip advice",
            "default": "Full day for wildlife: choose Arusha National Park for Mount Meru scenery, forest, lakes and game drives. Optional walks must be arranged with the park; sightings vary.",
            "max": 1000
        },
        "quick_nature": {
            "label": "Nature and coffee advice",
            "group": "Quick trip advice",
            "default": "Full day for waterfalls and coffee: choose Materuni near Moshi for a guided walk and hosted coffee experience, or a closer Meru foothills outing. Chemka springs is also a separate regional day option.",
            "max": 1000
        },
        "quick_two_days": {
            "label": "Two-day advice",
            "group": "Quick trip advice",
            "default": "Two days: combine city heritage with wildlife, or spend the second day on a single regional nature escape. An overnight stay makes the pace more comfortable.",
            "max": 1000
        },
        "quick_football": {
            "label": "Football travel advice",
            "group": "Quick trip advice",
            "default": "For 2027 football travel, build sightseeing around confirmed fixtures, venue, ticket access and transport. Do not rely on an unconfirmed match schedule or plan a distant excursion before kickoff.",
            "max": 1000
        },
        "package_overview_heading": {
            "label": "Itinerary overview heading",
            "group": "Day-trip planner",
            "default": "Arusha itinerary options at a glance",
            "max": 180
        },
        "next_trip_heading": {
            "label": "Onward travel heading",
            "group": "Onward safari and trekking",
            "default": "Continue your Tanzania journey",
            "max": 180
        },
        "next_trip_body": {
            "label": "Onward travel note",
            "group": "Onward safari and trekking",
            "default": "Use Arusha as a starting point for a longer wildlife safari or Mount Kilimanjaro trek. If you have onward arrangements, check travel times before confirming the day trip.",
            "max": 1000
        },
        "faq_airport_q": {
            "label": "Airport question",
            "group": "FAQ",
            "default": "What airport should US travelers use for Arusha?",
            "max": 250
        },
        "faq_airport_a": {
            "label": "Airport answer",
            "group": "FAQ",
            "default": "Many international travelers arrive at Kilimanjaro International Airport (JRO). Arusha Airport (ARK) is useful for domestic flights. Share your booking details before arranging pickup, leaving a comfortable connection and road-transfer buffer.",
            "max": 1000
        },
        "faq_park_q": {
            "label": "Arusha park planning question",
            "group": "FAQ",
            "default": "Can I visit Arusha National Park in one day?",
            "max": 250
        },
        "faq_park_a": {
            "label": "Arusha park planning answer",
            "group": "FAQ",
            "default": "Yes, a dedicated day trip from Arusha can include game drives, forest scenery and the Momella Lakes when routes are open. Walking and canoeing need advance arrangements, permission and current conditions. Confirm the gate, vehicle, admission and return time in your quote.",
            "max": 1000
        },
        "faq_pack_q": {
            "label": "Waterfall packing question",
            "group": "FAQ",
            "default": "What should I bring for a waterfall or coffee tour?",
            "max": 250
        },
        "faq_pack_a": {
            "label": "Waterfall packing answer",
            "group": "FAQ",
            "default": "Pack walking shoes with good grip, water, sun protection and a light layer or rain shell. Tell your guide about mobility and swimming ability before confirming the trail or any water activities.",
            "max": 1000
        }
    },
    "photo_fields": {
        "blog_hero": {
            "label": "Blog landing page — main background",
            "path": "discovery/arusha/assets/wildlife.webp",
            "alt": "Original regional wildlife photograph"
        },
        "featured": {
            "label": "Blog card / search sharing image",
            "path": "discovery/arusha/assets/carvings.webp",
            "alt": "Original photograph of carved wildlife figures in a regional craft collection"
        },
        "hero_art": {
            "label": "Hero photograph — left / mobile",
            "path": "discovery/arusha/assets/carvings.webp",
            "alt": "Carved wildlife figures in a regional craft collection"
        },
        "hero_falls": {
            "label": "Hero photograph — right",
            "path": "discovery/arusha/assets/forest-gorge.webp",
            "alt": "Regional forest gorge and waterfall"
        },
        "intro": {
            "label": "Introduction photo",
            "path": "discovery/arusha/assets/woven-art.webp",
            "alt": "Handcrafted bowls, cups and woven decorative baskets on display"
        },
        "stadium": {
            "label": "Arusha stadium exterior photo",
            "path": "discovery/arusha/assets/arusha-stadium.webp",
            "alt": "Exterior of the stadium in Arusha; construction surroundings visible"
        },
        "heritage": {
            "label": "Cultural Heritage Centre photo",
            "path": "discovery/arusha/assets/heritage-centre.webp",
            "alt": "Entrance sign and sculptures at the Cultural Heritage Centre"
        },
        "market": {
            "label": "Markets and beadwork",
            "path": "discovery/arusha/assets/beadwork.webp",
            "alt": "Rows of colourful beadwork and bracelets from an original local craft photograph"
        },
        "waterfall": {
            "label": "Mount Meru waterfalls card",
            "path": "discovery/arusha/assets/waterfalls.webp",
            "alt": "Water spilling over a green rock face in northern Tanzania"
        },
        "wildlife": {
            "label": "Wildlife card",
            "path": "discovery/arusha/assets/wildlife.webp",
            "alt": "Giraffes grazing in northern Tanzania's open countryside"
        },
        "materuni": {
            "label": "Materuni card",
            "path": "discovery/arusha/assets/forest-gorge.webp",
            "alt": "A green forest gorge with a distant waterfall"
        },
        "artisans": {
            "label": "Artisans and museums card",
            "path": "discovery/arusha/assets/colourful-craft.webp",
            "alt": "Colourful handcrafted decorative objects on display"
        },
        "gallery_1": {
            "label": "Gallery photo 1",
            "path": "discovery/arusha/assets/carvings.webp",
            "alt": "Carved giraffe figures arranged on a shelf"
        },
        "gallery_2": {
            "label": "Gallery photo 2",
            "path": "discovery/arusha/assets/wooden-art.webp",
            "alt": "Wooden cups, dishes and bowls displayed on a shelf"
        },
        "gallery_3": {
            "label": "Gallery photo 3",
            "path": "discovery/arusha/assets/display.webp",
            "alt": "Necklaces and hanging decorative accessories on a wall"
        }
    },
    "plans": {
        "city": {
            "days": 1,
            "name": "Arusha City & Culture",
            "sub": "Markets, art and coffee",
            "desc": "A flexible city day for culture lovers and football travellers with a shorter free window.",
            "steps": [
                [
                    "Morning",
                    "Meet at the agreed pick-up point. Explore Clock Tower, Soko Kuu and Maasai Market with your local guide."
                ],
                [
                    "Midday",
                    "Take time for local lunch and coffee at a café."
                ],
                [
                    "Afternoon",
                    "Visit Cultural Heritage Centre; choose a museum or artisan workshop if opening times and pace allow. Return to Arusha."
                ]
            ]
        },
        "safari": {
            "days": 1,
            "name": "Arusha National Park Safari",
            "sub": "Game drive & scenic views",
            "desc": "A full day for first-time safari visitors, photographers and wildlife lovers.",
            "steps": [
                [
                    "Morning",
                    "Transfer from Arusha to the park; explore game-drive routes and volcanic landscapes."
                ],
                [
                    "Midday",
                    "Stop for a packed meal at the approved location if included."
                ],
                [
                    "Afternoon",
                    "Explore Momella Lakes or approved viewpoints; ranger walk or canoe only where pre-arranged. Return to Arusha."
                ]
            ]
        },
        "water": {
            "days": 1,
            "name": "Meru Foothills & Coffee",
            "sub": "Nature, waterfall or lake",
            "desc": "A nature-inspired day close to Arusha, with route and pace adapted to the group.",
            "steps": [
                [
                    "Morning",
                    "Choose a guided Lake Duluti walk or a Napuru/Themi waterfall outing depending on conditions."
                ],
                [
                    "Midday",
                    "Arrange a local meal or café break."
                ],
                [
                    "Afternoon",
                    "Learn about coffee with a Tengeru host if available; return to your accommodation."
                ]
            ]
        },
        "materuni": {
            "days": 1,
            "name": "Materuni Waterfall & Coffee",
            "sub": "Kilimanjaro region",
            "desc": "A longer drive towards Moshi, with a guided walk and a coffee experience.",
            "steps": [
                [
                    "Early morning",
                    "Depart Arusha for Materuni village near Moshi."
                ],
                [
                    "Midday",
                    "Explore the waterfall trail; enjoy a hosted meal and coffee session if agreed."
                ],
                [
                    "Afternoon",
                    "Return to Arusha, allowing sufficient driving time. Not suitable for a short matchday break."
                ]
            ]
        },
        "springs": {
            "days": 1,
            "name": "Chemka Springs Retreat",
            "sub": "Natural pool near Rundugai",
            "desc": "A full-day outing east of Arusha, with time by the shaded natural pool.",
            "steps": [
                [
                    "Morning",
                    "Travel to Chemka / Kikuletwa near Rundugai by suitable vehicle."
                ],
                [
                    "Midday",
                    "Enjoy a relaxed visit; swim only if appropriate and site rules permit. Request a picnic or meal."
                ],
                [
                    "Afternoon",
                    "Return to Arusha with time for onward plans."
                ]
            ]
        },
        "heritage": {
            "days": 2,
            "name": "Arusha Heritage & Wildlife",
            "sub": "Two days · one overnight",
            "desc": "Pair Arusha’s thriving culture with a classic northern Tanzania game drive.",
            "steps": [
                [
                    "Day 1 · Arusha city",
                    "Clock Tower, markets, coffee and Cultural Heritage Centre. Optional museum or artisan workshop. Overnight in Arusha, accommodation by agreement."
                ],
                [
                    "Day 2 · Arusha National Park",
                    "Morning and afternoon game drive including scenic viewpoints and Momella Lakes where permitted. Return to Arusha, or transfer onward if timings allow."
                ]
            ]
        },
        "foothills": {
            "days": 2,
            "name": "Arusha & Kilimanjaro Foothills",
            "sub": "Two days · one overnight",
            "desc": "A cultural introduction and a scenic full day in the Kilimanjaro region.",
            "steps": [
                [
                    "Day 1 · Arusha culture",
                    "Explore markets, art, museums, coffee shops and local food. Overnight in Arusha."
                ],
                [
                    "Day 2 · Regional nature escape",
                    "Choose Materuni waterfall and coffee near Moshi or Chemka springs near Rundugai. One full-day destination, not both; return to Arusha or arrange onward transfer."
                ]
            ]
        }
    }
}
JSON, true, 512, JSON_THROW_ON_ERROR);
