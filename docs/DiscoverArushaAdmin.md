# Blog and Discover Arusha editor

1. Sign in using an existing administrator account.
2. Open **Blog Posts**. Choose **Edit Discover Arusha** to change the interactive guide and the general blog landing background.
3. Under **Photo library**, select a replacement JPEG, PNG, GIF or WebP photo, update its description and save. The original and previous uploads are retained. Tick **Restore original photo and description** to revert a particular slot.
4. Open the relevant text section to edit titles, introductory paragraphs, experience cards, gallery notes, accommodation or the individual itinerary text. Save and check the public guide using **View guide**. The map and one-/two-day switching retain their existing structure; the stadium access and independent travel disclaimer remains fixed. Edit only verified facts and approved photography.
5. For ordinary blog posts, use **Create New Post** or **Edit**. Upload a featured cover, or use the editor image upload control for a photo in the body. Existing article links and viewing counts remain unchanged when editing titles or photographs.

## Persistence and deployment
- The editable Arusha guide values use the existing site_settings table under discover_arusha_guide; no new schema migration is required.
- Raster uploads are stored in storage/app/public/blog-photos, served through the application's /blog/media/{filename} route. They are not part of the Git source; preserve and back up both the database and storage directory across deployments. The image URL is stable and new photos receive new UUID filenames. A storage symlink is not needed for this route.
- Files are restricted to JPEG/PNG/GIF/WebP, at most 4 MB per file and no larger than 6000 × 6000 pixels. PHP's total request size may be smaller than the sum of multiple uploads; if necessary upload a few photos and save before replacing more.
- Default editorial images and copy ship in public/discovery/arusha and config/discover_arusha.php. Unchanged original defaults are always available. Confirm all content and rights before deploying publicly.

## Search and traveler information
- The guide's search title, description, decision guidance, FAQ and itinerary content are editable in the same admin editor. The main content, descriptions and all seven itinerary names render as ordinary HTML. Navigation uses the actual internal tour, destination and trekking routes.
- The page provides independent travel advice, not tournament tickets, fixtures, guaranteed sightings, prices or partnerships. No rating or unverified publication date is injected into article metadata.
- Benchmarks checked December 24, 2026: competitor guides at https://safarani.co.tz/articles/day-trips-from-arusha and https://arushalife.com/guides/day-trips-from-arusha informed the range of traveler questions only. The site's content is original. Official facts and visitor guidance were checked against https://www.tanzaniaparks.go.tz/nationalparks/arusha, https://www.tanzaniaparks.go.tz/tourism/visitor-information/tariff/arusha, https://www.tanzaniatourism.com/destination/materuni-waterfalls and https://www.tanzaniatourism.com/destination/lake-duluti. The TANAPA tariff period can change with dates, and the page quotes no unverified rates.
- Google's current search optimization guidance (https://developers.google.com/search/docs/fundamentals/ai-optimization-guide) emphasizes accurate, useful original information and normal SEO rather than special AI-only markup. Article and breadcrumb metadata reflect actual visible content; neither search results nor AI inclusion is guaranteed.
