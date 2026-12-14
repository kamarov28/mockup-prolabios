<?php

namespace App\Services\System;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CaptchaService
{
    /** Minimum reCAPTCHA v3 score to be considered human (0.0â€“1.0; higher = more confident) */
    private const MIN_HUMAN_SCORE = 0.5;

    /**
     * Verify CAPTCHA token (reCAPTCHA v3 or Cloudflare Turnstile) if enabled in config.
     *
     * Behaviour:
     * - No secret keys configured â†’ pass (local/dev; honeypot + rate limit still apply)
     * - Secret configured + missing/invalid token â†’ fail
     * - API network error in production â†’ fail closed
     * - API network error in local/testing â†’ fail open (so dev is not blocked)
     */
    public static function verify(Request $request): bool
    {
        $recaptchaSecret = config('services.recaptcha.secret');
        $turnstileSecret = config('services.turnstile.secret');

        // 1. Google reCAPTCHA v3 Verification
        if (! empty($recaptchaSecret)) {
            $token = $request->input('g-recaptcha-response');
            if (empty($token)) {
                Log::warning('Captcha failed: Missing reCAPTCHA token.', ['ip' => $request->ip()]);

                return false;
            }

            try {
                $response = Http::asForm()
                    ->timeout(5)
                    ->post('https://www.google.com/recaptcha/api/siteverify', [
                        'secret' => $recaptchaSecret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);

                $data = $response->json();
                $success = (bool) ($data['success'] ?? false);
                $score = (float) ($data['score'] ?? 0.0);

                if (! $success || $score < self::MIN_HUMAN_SCORE) {
                    Log::warning('Captcha verification failed or low score.', [
                        'ip' => $request->ip(),
                        'score' => $score,
                        'errors' => $data['error-codes'] ?? [],
                    ]);

                    return false;
                }

                return true;
            } catch (\Throwable $e) {
                Log::error('Error contacting reCAPTCHA API: '.$e->getMessage());

                return self::onProviderError();
            }
        }

        // 2. Cloudflare Turnstile Verification
        if (! empty($turnstileSecret)) {
            $token = $request->input('cf-turnstile-response');
            if (empty($token)) {
                Log::warning('Captcha failed: Missing Turnstile token.', ['ip' => $request->ip()]);

                return false;
            }

            try {
                $response = Http::asForm()
                    ->timeout(5)
                    ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $turnstileSecret,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);

                $data = $response->json();

                return (bool) ($data['success'] ?? false);
            } catch (\Throwable $e) {
                Log::error('Error contacting Turnstile API: '.$e->getMessage());

                return self::onProviderError();
            }
        }

        return true;
    }

    /**
     * Network / provider errors: fail closed in production, fail open elsewhere.
     */
    private static function onProviderError(): bool
    {
        if (app()->environment('production')) {
            Log::warning('Captcha provider unreachable â€” failing closed in production.');

            return false;
        }

        // Local / testing: do not block developers when CAPTCHA API is down
        return true;
    }
}
