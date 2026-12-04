<?php

namespace App\Http\Controllers\Concerns;

use App\Services\TurnstileVerifier;
use App\Support\FormTiming;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

trait PreventsSpam
{
    /**
     * Detect automated (bot) form submissions via a hidden "honeypot" field.
     *
     * The public booking/inquiry forms include a hidden text input named
     * "website" that real visitors never see or fill. Spam bots fill in every
     * field they find, so a non-empty value here is a reliable bot signal.
     */
    protected function isSpamSubmission(Request $request): bool
    {
        return filled($request->input('website'));
    }

    /**
     * A real visitor needs at least a couple of seconds to see and fill the
     * form. Bots that fetch the page and immediately POST do not. Missing or
     * tampered timing tokens are treated as suspicious too.
     */
    protected function isSubmittedTooFast(Request $request, int $minSeconds = 3): bool
    {
        $token = $request->input('form_ts');
        $elapsed = is_string($token) ? FormTiming::elapsedSeconds($token) : null;

        return $elapsed === null || $elapsed < $minSeconds;
    }

    protected function bookingSubmissionKey(Request $request): string
    {
        $payload = $request->only([
            'form_ts', 'name', 'email', 'phone', 'phone_country_code', 'adults', 'children',
            'tour_id', 'tour_name', 'travel_date', 'travelers', 'accommodation', 'message',
        ]);
        ksort($payload);

        return hash('sha256', json_encode([$request->path(), $payload], JSON_INVALID_UTF8_SUBSTITUTE));
    }

    protected function bookingReceived(Request $request, string $message)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    protected function passesTurnstile(Request $request): bool
    {
        $token = $request->input('cf-turnstile-response');

        return ($token === null || is_string($token))
            && app(TurnstileVerifier::class)->passes($token, $request->ip());
    }

    /**
     * IP + user agent captured on every booking so the admin panel and the
     * `bookings:clean` command have something to work with when telling
     * genuine inquiries apart from bot/spam noise after the fact.
     */
    protected function requestMeta(Request $request): array
    {
        $meta = [
            'ip_address' => (string) $request->ip(),
            'user_agent' => (string) substr((string) $request->userAgent(), 0, 255),
        ];

        // These columns were added by the security update's migration
        // (add_tracking_fields_to_bookings_table). If that migration has NOT
        // been run yet on this server, including the columns would make the
        // INSERT throw ("no column named ip_address") and the booking would be
        // lost. So we only ever pass columns that actually exist — the booking
        // saves either way, and gains tracking data once the migration runs.
        // Cached per-request so we don't hit the schema on every field.
        static $existing = null;
        if ($existing === null) {
            try {
                $existing = Schema::getColumnListing('bookings');
            } catch (\Throwable $e) {
                $existing = [];
            }
        }

        return array_intersect_key($meta, array_flip($existing));
    }

    /**
     * Logs a blocked attempt and gives its IP a strike. Enough strikes within
     * the window earns the IP a temporary block, enforced by the
     * BlockSuspiciousIps middleware on the next request.
     */
    protected function logSpamAttempt(Request $request, string $reason): void
    {
        Log::channel('bookings')->warning('Blocked suspicious booking submission', [
            'reason' => $reason,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'path' => $request->path(),
        ]);

        $this->recordSpamStrike($request);
    }

    private function recordSpamStrike(Request $request): void
    {
        $strikesKey = 'booking_spam_strikes:'.$request->ip();
        $strikes = (int) Cache::get($strikesKey, 0) + 1;
        Cache::put($strikesKey, $strikes, now()->addHour());

        if ($strikes >= 5) {
            Cache::put('booking_ip_blocked:'.$request->ip(), true, now()->addDay());
            Log::channel('bookings')->warning('IP temporarily blocked after repeated suspicious booking attempts', [
                'ip' => $request->ip(),
                'strikes' => $strikes,
            ]);
        }
    }
}
