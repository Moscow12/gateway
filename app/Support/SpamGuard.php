<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Throwable;

/**
 * Lightweight, self-hosted spam protection for public forms.
 *
 * Put the <x-spam-guard /> Blade component inside the form, then call
 * SpamGuard::check($request) in the controller. It returns null when the
 * submission looks human, or a short reason string when it looks like a bot.
 */
class SpamGuard
{
    /** Hidden field that real visitors never see, so never fill in. */
    public const HONEYPOT_FIELD = 'website_url';

    /** Encrypted timestamp of when the form was rendered. */
    public const TOKEN_FIELD = 'form_started';

    /** A person needs at least this many seconds to fill in a form. */
    public const MIN_SECONDS = 4;

    /** Older forms must be resubmitted (stops bots re-using one token forever). */
    public const MAX_SECONDS = 60 * 60 * 6;

    public const REASON_EXPIRED = 'expired';

    public static function token(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    public static function check(Request $request): ?string
    {
        // 1. Honeypot was filled in
        if (filled($request->input(self::HONEYPOT_FIELD))) {
            return 'honeypot';
        }

        // 2. Timing: missing/forged token, or submitted faster than a person could type
        try {
            $started = (int) Crypt::decryptString((string) $request->input(self::TOKEN_FIELD));
        } catch (Throwable) {
            return 'missing-token';
        }

        $elapsed = now()->timestamp - $started;
        if ($elapsed < self::MIN_SECONDS) {
            return 'too-fast';
        }
        if ($elapsed > self::MAX_SECONDS) {
            return self::REASON_EXPIRED;
        }

        // 3. Content patterns typical of spam bots
        if (self::looksLikeGibberish((string) $request->input('name'))) {
            return 'gibberish-name';
        }
        if (self::isDotStuffedGmail((string) $request->input('email'))) {
            return 'dotted-gmail';
        }
        if (self::countLinks((string) $request->input('message')) >= 2) {
            return 'too-many-links';
        }

        return null;
    }

    /**
     * Random-letter names such as "Nmgxlmg" or "Okvgnrh Mdwpcvkag":
     * a run of 5+ consonants, or a 5+ letter word with no vowels at all.
     * "h" is left out of the run because real clusters lean on it
     * ("Strengths", "Schwartz", "Mchwampaka").
     */
    public static function looksLikeGibberish(string $name): bool
    {
        foreach (preg_split('/\s+/', mb_strtolower(trim($name))) as $word) {
            $letters = preg_replace('/[^a-z]/', '', $word);
            if (strlen($letters) < 5) {
                continue;
            }
            if (preg_match('/[bcdfgjklmnpqrstvwxz]{5,}/', $letters)) {
                return true;
            }
            if (! preg_match('/[aeiouy]/', $letters)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Gmail ignores dots, so bots pad addresses ("a.ko.h.i.k.of77@gmail.com")
     * to look unique. Real people rarely have three or more dots.
     */
    public static function isDotStuffedGmail(string $email): bool
    {
        [$local, $domain] = array_pad(explode('@', mb_strtolower(trim($email)), 2), 2, '');

        if (! in_array($domain, ['gmail.com', 'googlemail.com'], true)) {
            return false;
        }

        return substr_count($local, '.') >= 3;
    }

    public static function countLinks(string $text): int
    {
        return preg_match_all('~(https?://|www\.)\S+~i', $text);
    }
}
