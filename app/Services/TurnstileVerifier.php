<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileVerifier
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * Verifies the "cf-turnstile-response" token against Cloudflare.
     *
     * Verification is optional until a site or secret key is configured.
     */
    public function passes(?string $token, ?string $ip): bool
    {
        $secret = config('services.turnstile.secret_key');

        if (!$secret) {
            return !config('services.turnstile.site_key');
        }

        if (!$token || strlen($token) > 2048) {
            return false;
        }

        try {
            $response = Http::asForm()->connectTimeout(3)->timeout(6)->post(self::VERIFY_URL, [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]);

            return $response->successful() && $response->json('success') === true;
        } catch (\Throwable) {
            Log::channel('bookings')->error('Turnstile verification request failed.');

            // Fail closed: if we can't reach Cloudflare, treat it as a failed
            // check rather than silently letting every submission through.
            return false;
        }
    }
}
