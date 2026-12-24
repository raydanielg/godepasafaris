<?php

namespace App\Http\Controllers\Concerns;

use App\Mail\BookingInquiry;
use App\Mail\CustomerConfirmation;
use App\Models\Booking;
use App\Services\TurnstileVerifier;
use App\Support\FormTiming;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
     * Return an explicit validation error for stale/too-fast forms rather
     * than silently losing a legitimate customer's inquiry.
     */
    protected function bookingTimingFailure(Request $request)
    {
        $token = $request->input('form_ts');
        $elapsed = is_string($token) ? FormTiming::elapsedSeconds($token) : null;

        if ($elapsed === null) {
            $this->logSpamAttempt($request, 'invalid_timing');

            return $this->bookingError($request, 'Refresh the page and try submitting again.', 422, 'form');
        }

        if ($elapsed > FormTiming::MAX_AGE_SECONDS) {
            return $this->bookingError($request, 'This form has expired. Wait a moment and try again.', 422, 'form', true);
        }

        if ($elapsed < 3) {
            // Autofill or a fast retry can be human; do not strike the IP.
            return $this->bookingError($request, 'Please wait a moment and try submitting again.', 422, 'form');
        }

        return null;
    }

    protected function bookingSubmissionKey(Request $request): string
    {
        // Crypt generates random ciphertext for each render. A token can
        // authorize one booking, independent of changed fields or endpoint.
        return FormTiming::submissionKey($request->input('form_ts'));
    }

    protected function bookingReceived(Request $request, string $message)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'next_form_ts' => FormTiming::token(),
            ]);
        }

        return back()->with('success', $message);
    }

    protected function bookingError(Request $request, string $message, int $status, string $field, bool $refreshToken = false)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(array_merge(
                ['success' => false, 'message' => $message],
                $refreshToken ? ['next_form_ts' => FormTiming::token()] : []
            ), $status);
        }

        return back()->withErrors([$field => $message])->withInput();
    }

    /** Normalize text before validation so tag-only names are not accepted. */
    protected function normalizeBookingText(Request $request): void
    {
        foreach (['name', 'message', 'tour_name'] as $field) {
            $value = $request->input($field);
            if (is_string($value)) {
                $value = trim(strip_tags($value));
                $request->merge([$field => $value === '' ? null : $value]);
            }
        }
    }

    /** A replay is successful only when the saved inquiry is identical. */
    protected function bookingReplay(Request $request, Booking $booking, array $attributes, string $message)
    {
        foreach ($attributes as $column => $value) {
            $saved = $column === 'travel_date' ? $booking->travel_date?->toDateString() : $booking->{$column};
            if ($saved !== $value && ($saved === null || $value === null || (string) $saved !== (string) $value)) {
                return $this->bookingError($request, 'This form already sent a different inquiry. Review your details, wait a moment and submit again.', 409, 'form', true);
            }
        }

        return $this->bookingReceived($request, $message);
    }

    /**
     * All public booking endpoints share the same save-before-mail flow.
     * DB unique constraint prevents concurrent token reuse; an identical
     * network retry is acknowledged without a second booking or email.
     */
    protected function saveWebBooking(Request $request, array $attributes, array $details, string $message)
    {
        $key = $this->bookingSubmissionKey($request);
        $attributes = array_merge([
            'safari_package_id' => null,
            'tour_id' => null,
            'tour_name' => null,
            'travel_date' => null,
            'travelers' => null,
            'accommodation' => null,
            'message' => null,
            'user_id' => null,
        ], $attributes);

        try {
            $previous = Booking::where('submission_key', $key)->first();
            if ($previous) {
                return $this->bookingReplay($request, $previous, $attributes, $message);
            }

            // Validate the inquiry before reaching this point so a typo
            // does not consume a one-use Turnstile challenge.
            if (!$this->passesTurnstile($request)) {
                // Expired challenges and verifier outages can affect humans.
                $this->logSpamAttempt($request, 'turnstile_failed', false);

                return $this->bookingError($request, 'Please complete the verification and try again.', 422, 'captcha');
            }

            $booking = Booking::firstOrCreate(['submission_key' => $key], array_merge($attributes, $this->requestMeta($request)));
        } catch (\Throwable $error) {
            // Do not log raw contact details or SQL bindings.
            Log::channel('bookings')->error('Booking save failed', ['path' => $request->path(), 'exception' => get_class($error)]);

            return $this->bookingError($request, 'Sorry - we could not save your inquiry due to a technical issue. Please try again in a moment, or contact us directly.', 500, 'booking');
        }

        if (!$booking->wasRecentlyCreated) {
            return $this->bookingReplay($request, $booking, $attributes, $message);
        }

        Log::channel('bookings')->info('Booking saved', ['id' => $booking->id]);

        // A mail failure never erases an already-saved booking. The admin
        // can see the booking and deliver confirmation later.
        try {
            Mail::to(config('mail.booking_recipients'))->send(new BookingInquiry($details));
        } catch (\Throwable $error) {
            Log::channel('bookings')->error('Admin booking notification failed', ['id' => $booking->id, 'exception' => get_class($error)]);
        }

        try {
            Mail::to($attributes['email'])->send(new CustomerConfirmation($details));
        } catch (\Throwable $error) {
            Log::channel('bookings')->error('Customer booking notification failed', ['id' => $booking->id, 'exception' => get_class($error)]);
        }

        return $this->bookingReceived($request, $message);
    }

    protected function packageInquiry(Request $request, $package, bool $safari)
    {
        $message = 'Thank you! Your inquiry has been received. Our team will contact you soon.';
        $this->normalizeBookingText($request);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['bail', 'required', 'string', 'max:25', 'regex:/^\+?[0-9(). -]+$/', function ($field, $phone, $fail) {
                $digits = preg_replace('/\D/', '', $phone);
                if (strlen($digits) < 6 || strlen($digits) > 15) {
                    $fail('Please enter a valid phone number.');
                }
            }],
            'adults' => 'required|integer|min:1|max:50',
            'children' => 'nullable|integer|min:0|max:50',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Please check your input and try again.', 'errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $details = $validator->validated();
        $details['package'] = $package->title;

        return $this->saveWebBooking($request, [
            'safari_package_id' => $safari ? $package->id : null,
            'tour_name' => $package->title,
            'name' => $details['name'],
            'email' => $details['email'],
            'phone' => $details['phone'],
            'travelers' => trim($details['adults'].' Adults'.(!empty($details['children']) ? ', '.$details['children'].' Children' : '')),
            'message' => $details['message'],
        ], $details, $message);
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
        // lost. Only pass columns that actually exist; the booking still
        // saves and gains tracking data once the migration runs.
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
    protected function logSpamAttempt(Request $request, string $reason, bool $strike = true): void
    {
        Log::channel('bookings')->warning('Blocked suspicious booking submission', [
            'reason' => $reason,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'path' => $request->path(),
        ]);

        if ($strike) {
            $this->recordSpamStrike($request);
        }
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
