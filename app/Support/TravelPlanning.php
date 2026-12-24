<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Original, human-oriented planning guidance. It never writes to the CMS. */
final class TravelPlanning
{
    public static function destination(string $name, string $slug, ?string $location = null): array
    {
        // Facts are adapted from TANAPA's official park and trip-planning pages.
        // Exact sightings, trek dates, tariffs and stock photograph sites are unverified.
        $specific = [
            'serengeti' => ['Migration and game drives', 'Serengeti is part of the wider migration ecosystem. Herd movements follow grazing and water, so choose dates and camps carefully; no crossing is guaranteed.'],
            'ngorongoro' => ['Crater visit', 'Plan a crater day as a distinct part of the route. Confirm crater entry logistics, accommodation location and the transfer time to the next park.'],
            'tarangire' => ['Elephants and seasonal wildlife', 'Tarangire is known for elephants and its river draws animals in dry conditions. Ask how much time is planned for actual game drives.'],
            'manyara' => ['Lake and forest habitats', 'Lake Manyara combines lakeside and forest habitats. Wildlife and bird sightings vary with water and season.'],
            'nyerere' => ['Southern river landscapes', 'Discuss road or regional airstrip access and which permitted river or game-drive activities are available on your travel dates.'],
            'selous' => ['Southern safari planning', 'Confirm which protected area the operator plans to visit and exactly which park activities and transfers are included.'],
            'ruaha' => ['Wildlife and landscape', 'Ruaha offers varied river, hill and baobab habitats. Confirm the arrival logistics and time allowed for game drives.'],
            'mahale' => ['Chimpanzee trekking', 'Ask about access to the Lake Tanganyika shoreline, trekking eligibility and permit arrangements before deciding travel dates.'],
            'gombe' => ['Chimpanzee trekking', 'Gombe lies along Lake Tanganyika; clarify transport and the conditions of guided treks before booking.'],
            'zanzibar' => ['Safari and beach combination', 'Allow time for flights or other onward transfers and choose island activities according to location and season.'],
            'pemba' => ['Island extension', 'Confirm island access, transfers and any marine activity arrangements for your travel dates.'],
            'kilimanjaro' => ['Trekking and acclimatization', 'Compare routes by duration, ascent profile and accommodation. Discuss acclimatization, guide support and equipment before booking.'],
            'arusha' => ['Local experiences', 'Allow time around arrival or road transfers for Arusha local experiences if practical. Confirm which activities can fit the route.'],
            'katavi' => ['Remote western safari', 'Confirm seasonal road and airstrip options before planning game-drive days and onward connections.'],
        ];
        $match = ['Trip planning', 'Ask about the best route, activity availability and travel time for your dates. Conditions and wildlife sightings can vary.'];
        foreach ($specific as $key => $detail) {
            if (str_contains(strtolower($slug), $key)) {
                $match = $detail;
                break;
            }
        }
        $region = $location ? ' in ' . self::clean($location) : '';
        return [
            'title' => $name . ' Travel Guide & Safari Planning',
            'description' => self::sentence($name . $region . ': ' . $match[1]),
            'heading' => 'Planning a visit to ' . $name,
            'intro' => 'Build this destination into your Tanzania itinerary according to available safari days, travel month and priorities. ' . ($region ? 'Check the route and access for your planned dates.' : ''),
            'items' => [$match, ['Travel arrangements', 'Confirm transfer duration, permitted activities, entry fees and lodging. For travel from the United States, allow for your international flight separately and ask for the written quote in USD.']],
        ];
    }

    public static function package(string $name, ?int $days, ?string $summary): array
    {
        $duration = $days && $days > 0 ? "{$days}-day " : '';
        $title = preg_match('/safari|tanzania/i', $name) ? $name : $name . ' Tanzania Safari';
        $summary = self::clean($summary ?? '');
        $description = self::sentence($summary ?: $name . '. Compare the route, dates, lodging and package inclusions; request a written USD quote.');
        return [
            'title' => $title,
            'description' => $description,
            'heading' => 'Plan your ' . ($duration ?: 'Tanzania ') . 'safari',
            'intro' => $name . ' is a starting point for planning your own travel dates and party. Review the listed itinerary and discuss any changes before accepting a quote.',
            'items' => [
                ['Duration and transfers', 'Check which days are spent driving between locations and which include planned activities. Allow separate time for your international flights and arrival.'],
                ['What does the price cover?', 'Ask for a written quote in USD, confirming per-person or per-party basis, travel dates, lodge and room arrangements, park fees, vehicle, guide, meals, transfers and any excluded activities.'],
                ['Travel party', 'Share traveler numbers, ages, accommodation priorities and accessibility needs. Confirm availability and cancellation terms in writing before making a payment.'],
            ],
        ];
    }

    public static function cultural(string $name, ?string $region, ?string $duration, ?string $description): array
    {
        $location = $region ? ' in ' . self::clean($region) : '';
        return [
            'title' => $name . ' | Tanzania Cultural Tour',
            'description' => self::sentence($name . $location . '. ' . (self::clean($description ?? '') ?: 'Plan locally arranged cultural experiences, visit duration and onward safari connections.')),
            'heading' => 'Planning your ' . $name . ' visit',
            'intro' => 'Confirm the host arrangements and the timing of this cultural experience before adding it to your larger Tanzania safari' . ($duration ? '. Listed duration: ' . self::clean($duration) : '') . '.',
            'items' => [
                ['Respectful visits', 'Ask about community consent, photography etiquette and the appropriate way to interact with hosts.'],
                ['Travel arrangements', 'Discuss transportation, duration, activity requirements and the actual price for your party before you travel.'],
            ],
        ];
    }

    public static function circuit(string $name, string $tagline): array
    {
        $details = match (true) {
            str_contains(strtolower($name), 'northern') => ['Parks and travel time', 'Allow adequate nights around Serengeti and discuss the best order for Tarangire and Ngorongoro, rather than loading too many parks into a short visit.'],
            str_contains(strtolower($name), 'southern') => ['Remote travel planning', 'Compare road and regional airstrip options to Nyerere and Ruaha. Confirm actual transfer time and which river, game-drive or walking activities are available.'],
            str_contains(strtolower($name), 'western') => ['Primates and remoteness', 'Confirm guided chimpanzee trekking arrangements, park access and additional time for remote transfers.'],
            default => ['Coast and wildlife', 'Discuss where to combine cultural visits, wildlife and coastal activities, and confirm transfers between each location.'],
        };
        return [
            'title' => $name . ' Tanzania Safari | Route and Parks',
            'description' => self::sentence($name . ': ' . self::clean($tagline) . '. Compare route, travel time and package arrangements.'),
            'heading' => 'Plan your ' . $name . ' itinerary',
            'intro' => 'Choose your trip pace with an itinerary and current transfer arrangements, rather than assuming all parks fit the same number of days.',
            'items' => [$details, ['From the United States', 'Discuss your Tanzanian arrival airport, total trip length and your preferred travel month, then request a written USD quote for your party.']],
        ];
    }

    private static function clean(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($text))));
    }

    private static function sentence(string $text): string
    {
        return Str::limit(self::clean($text), 155, '…');
    }
}
