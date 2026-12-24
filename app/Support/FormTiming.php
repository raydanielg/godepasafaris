<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;

/**
 * Encodes the time a form was rendered into a signed, opaque token so the
 * server can later measure how long the visitor took to submit it. Real
 * visitors need at least a couple of seconds to read and fill a form; bots
 * that fetch the page and immediately POST do not.
 */
class FormTiming
{
    public const MAX_AGE_SECONDS = 6 * 60 * 60;

    public static function token(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    /**
     * A previously verified token has one stable identity even when the
     * outer base64/JSON serialization is reformatted. IV is random on
     * every render; the authenticated IV+ciphertext identify that form.
     */
    public static function submissionKey(string $token): string
    {
        $payload = json_decode(base64_decode($token), true, 512, JSON_THROW_ON_ERROR);
        $iv = base64_encode(base64_decode($payload['iv']));
        $value = base64_encode(base64_decode($payload['value']));

        return hash('sha256', 'web-booking:'.$iv.'.'.$value);
    }

    /**
     * Seconds between render and submission, or null if the token is
     * missing/tampered with (itself a signal worth treating as suspicious).
     */
    public static function elapsedSeconds(?string $token): ?int
    {
        if (!$token || strlen($token) > 2048) {
            return null;
        }

        try {
            $decoded = Crypt::decryptString($token);
        } catch (\Throwable) {
            return null;
        }

        if (!ctype_digit($decoded) || strlen($decoded) > 12) {
            return null;
        }

        $elapsed = now()->timestamp - (int) $decoded;

        return $elapsed >= 0 ? $elapsed : null;
    }
}
