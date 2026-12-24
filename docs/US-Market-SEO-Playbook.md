# Go Deep Africa Safari - US traveler search intent and AI discovery
Review branch: excel/website-refresh-review | Research snapshot: 24 December 2026

## Research basis
These are observed search-result themes and buyer-intent hypotheses, not paid keyword-volume estimates, impressions, rankings or guaranteed future traffic. The exact US country-filtered Google Search Console performance report was unavailable. Verify query impressions, clicks, CTR and average position after deploying and allowing recrawl. Do not claim a rank or search volume without reliable data.

| Page family | Primary query intent (examples) | Useful answers and conversion |
|---|---|---|
| Homepage | Tanzania safari tours; Tanzania safari from USA | Operator and Arusha base, compare trips, planning time, airport, quote in USD |
| All tours / safari | Tanzania safari packages; 7-day Tanzania safari; private Tanzania safari | Distinct durations and confirmed locations; itinerary, party size, lodging, inclusions and exclusions |
| Safari style | luxury Tanzania safari; budget Tanzania safari; private African safari; cultural safari; photographic safari | Explain the practical difference, realistic accommodations, vehicle and guiding, cost factors and traveler fit |
| Northern, southern, western circuits | Northern Circuit Tanzania safari; southern Tanzania safari; western Tanzania wildlife | Geographic differences, travel logistics, pace, wildlife/activities, linked parks and packages |
| Destination pages | Serengeti safari; Ngorongoro Crater safari; Tarangire elephants; Lake Manyara; Ruaha and Nyerere; Arusha National Park | Page-specific landscape, seasonal considerations, realistic encounters, transfer and combination options |
| Kilimanjaro | climb Kilimanjaro; Lemosho route 7/8 days; Machame vs Marangu; Kilimanjaro cost | Route-specific stages, days, altitude, acclimatization, quote components, gear, route comparison; no summit guarantees |
| Zanzibar | Zanzibar safari and beach vacation; Zanzibar after safari; Stone Town | Transfer options, time, lodging, activities and current travel entry guidance |
| Discover Arusha blog | things to do in Arusha; day trips from Arusha; waterfall coffee tour; Maasai Market | One/two-day planning, real imagery, cultural respect, travel distance and time caveats; illustrative map; no confirmed match fixtures |
| Blog articles | specific question tied to article topic | Real story, direct answer, author/business identity, contextual links, no fabricated first-hand experience |
| FAQ/help/booking/packing | Tanzania safari cost; Tanzania visa for US citizens; safari packing list; what is included | Clear and actionable answers, official links for changing entry/health rules, booking inquiry not reservation |
| About/contact/impact/reviews | local Arusha safari operator; Go Deep Africa Safari reviews; responsible Tanzania travel | Real operator identity, actual guest feedback if available, transparent quote and contact, no fake claims |
| Privacy / terms | branded policy queries | Preserve accurate policy text; never keyword-stuff legal pages |

## Source references (internal research)
- Google Search Essentials: https://developers.google.com/search/docs/essentials
- Google generative AI Search guidance: https://developers.google.com/search/docs/fundamentals/ai-optimization-guide
- Google canonical guidance: https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
- Google recrawl: https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl
- OpenAI Search crawler policy: https://developers.openai.com/api/docs/bots
- Competitor intent examples (not copy/rank/volume claims): https://kearsleys.tz/blog/how-many-days-tanzania-safari-from-us ; https://altezzatravel.com/tanzania-safari/tours ; https://kearsleys.tz/safari/serengeti-national-park ; https://www.spidertours.co.tz/lemosho-route-7days ; https://www.safari-tz.com/climb-kilimanjaro ; https://arushalife.com/guides/day-trips-from-arusha
- Public facts: https://tanzaniaparks.go.tz/nationalparks/Serengeti ; https://tanzaniaparks.go.tz/nationalparks/Tarangire ; https://www.tanzaniaparks.go.tz/nationalparks/arusha ; https://visa.immigration.go.tz/guidelines ; https://travel.state.gov/en/international-travel/travel-advisories/tanzania.html ; https://wwwnc.cdc.gov/travel/destinations/traveler/none/tanzania

## Technical search rules
- One useful, unique title, description and prominent H1 for each page; descriptive links; actual dates/locations only; no keyword-stuffed meta keyword tags.
- Use crawlable HTML, accessible headings and descriptive image alt. Keep each distinct route/page useful even without JS. Asset media must not masquerade as a verified destination photo.
- Emit valid structured data with only visible, truthful information; no fictional ratings, guest counts or price guarantees. Search features may choose not to show markup.
- Clean canonical links (no /public duplicates, no lang/set_currency/filter parameters); retain meaningful user-facing filters and language switch. Do not advertise noncanonical hreflang variants. Real removed URLs are 404, exact equivalents use 301; no universal home-page redirects.
- sitemap.xml lists current public indexable pages. Robots allows public search crawlers including OAI-SearchBot, with private/auth/api excluded. This does not change any separate training opt-out preferences. Review production CDN/WAF verified bot controls, not by trusting spoofable user agents or disabling booking protection.
- Do not duplicate pages for every synonym or city. Do not publish AI-generated mass thin pages, fake statistics, fake guest reviews or invented location photos. No special AI schema or llms.txt is required to appear in search.

## Historical GSC reconciliation
December 4 export: 514 alternative proper canonical, 131 redirect, 23 404, 2 5xx, 1 other 4xx, 26 crawled-not-indexed, 17 discovered-not-indexed, 3 Google chose different canonical. The 514 URL drilldown had 450 lang parameters, 301 /public paths (overlapping), 13 set_currency, 18 category, 12 region, 14 section. All 514 were parameter variants or /public addresses, spanning 77 normalized paths. On this isolated local copy, 44 historical DB-backed paths were unavailable: 42 were independently checked on the live website as 200 with canonical, and 2 timed out. Preserve existing production data. The fresh per-URL 404/5xx/4xx and crawled-not-indexed exports remain needed.

## Deployment and monitoring
1. Review local page edits, CMS controls, approved destination photos and tests. Back up production media/database and verify branch/deployment revision before release.
2. Configure server APP_URL to canonical HTTPS host; verify .htaccess redirects, robots.txt, sitemap.xml, public page/asset responses, noindex settings and production booking Turnstile. Do not import the review SQLite database.
3. Submit updated sitemap in Search Console after deployment, inspect high-value updated URLs, request recrawl, then validate fixed errors. Do not request indexing for each duplicate variant.
4. Filter Search Console Performance by United States and page; baseline query clicks/impressions, CTR and conversion-qualified inquiries. Compare after recrawl, not a promise of timing or rank.
5. Monitor Google AI/discovery report if available, human-readable referral traffic and real inquiries. Search eligibility is not guaranteed placement.
