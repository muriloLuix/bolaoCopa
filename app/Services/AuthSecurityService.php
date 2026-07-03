<?php

namespace App\Services;

use App\Models\AuthLoginEvent;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthSecurityService
{
    public function assertLoginAllowed(Request $request): void
    {
        $this->rejectHoneypot($request);
        $this->rejectBlockedIp($request);
        $this->rejectAutomatedClient($request);
        $this->enforceIpRateLimit($request);
        $this->detectCredentialStuffing($request);
    }

    public function recordFailedAttempt(Request $request, ?string $reason = null): void
    {
        AuthLoginEvent::create([
            'usu_id' => null,
            'email_attempted' => Str::lower((string) $request->input('email')),
            'ip_address' => (string) $request->ip(),
            'country_code' => $this->resolveCountryCode($request),
            'user_agent_hash' => $this->userAgentHash($request),
            'success' => false,
            'failure_reason' => $reason,
            'suspicious' => false,
            'created_at' => now(),
        ]);
    }

    public function recordSuccessfulLogin(Usuario $user, Request $request): void
    {
        $country = $this->resolveCountryCode($request);
        $suspiciousReason = $this->detectImpossibleTravel($user, $country);

        $event = AuthLoginEvent::create([
            'usu_id' => $user->usu_id,
            'email_attempted' => $user->email,
            'ip_address' => (string) $request->ip(),
            'country_code' => $country,
            'user_agent_hash' => $this->userAgentHash($request),
            'success' => true,
            'failure_reason' => null,
            'suspicious' => $suspiciousReason !== null,
            'suspicious_reason' => $suspiciousReason,
            'created_at' => now(),
        ]);

        if ($suspiciousReason) {
            Log::warning('Login suspeito: viagem impossível detectada', [
                'usu_id' => $user->usu_id,
                'email' => $user->email,
                'country' => $country,
                'ip' => $request->ip(),
                'reason' => $suspiciousReason,
                'event_id' => $event->id,
            ]);
        }
    }

    private function rejectHoneypot(Request $request): void
    {
        if ($request->filled('website')) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }
    }

    private function rejectBlockedIp(Request $request): void
    {
        $blockKey = $this->ipBlockKey($request);

        if (RateLimiter::tooManyAttempts($blockKey, 1)) {
            throw ValidationException::withMessages([
                'email' => 'Muitas tentativas detectadas. Tente novamente mais tarde.',
            ]);
        }
    }

    private function rejectAutomatedClient(Request $request): void
    {
        if (! $this->looksAutomated($request)) {
            return;
        }

        RateLimiter::hit($this->ipRateKey($request), 60);

        Log::notice('Cliente automatizado bloqueado no login', [
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 200),
        ]);

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    private function enforceIpRateLimit(Request $request): void
    {
        $key = $this->ipRateKey($request);
        $max = config('auth_security.ip_max_attempts_per_minute', 20);

        if (RateLimiter::tooManyAttempts($key, $max)) {
            throw ValidationException::withMessages([
                'email' => 'Muitas tentativas a partir deste endereço. Aguarde um minuto.',
            ]);
        }

        RateLimiter::hit($key, 60);
    }

    private function detectCredentialStuffing(Request $request): void
    {
        $email = Str::lower(trim((string) $request->input('email', '')));

        if ($email === '') {
            return;
        }

        $ip = (string) $request->ip();
        $cacheKey = 'auth:stuffing:'.$ip;
        $window = config('auth_security.credential_stuffing_window_seconds', 60);
        $threshold = config('auth_security.credential_stuffing_email_threshold', 5);

        $emails = Cache::get($cacheKey, []);

        if (! in_array($email, $emails, true)) {
            $emails[] = $email;
            Cache::put($cacheKey, $emails, $window);
        }

        if (count($emails) < $threshold) {
            return;
        }

        $blockDuration = config('auth_security.ip_block_duration_seconds', 3600);
        RateLimiter::hit($this->ipBlockKey($request), $blockDuration);

        Log::warning('Credential stuffing detectado', [
            'ip' => $ip,
            'distinct_emails' => count($emails),
            'emails_sample' => array_slice($emails, 0, 10),
        ]);

        throw ValidationException::withMessages([
            'email' => 'Atividade suspeita detectada. Tente novamente mais tarde.',
        ]);
    }

    private function detectImpossibleTravel(Usuario $user, ?string $countryCode): ?string
    {
        if (! $countryCode) {
            return null;
        }

        $lastSuccess = AuthLoginEvent::query()
            ->where('usu_id', $user->usu_id)
            ->where('success', true)
            ->whereNotNull('country_code')
            ->orderByDesc('created_at')
            ->first();

        if (! $lastSuccess || ! $lastSuccess->country_code) {
            return null;
        }

        if (strcasecmp($lastSuccess->country_code, $countryCode) === 0) {
            return null;
        }

        $minutes = config('auth_security.impossible_travel_minutes', 30);
        $elapsed = $lastSuccess->created_at?->diffInMinutes(now()) ?? $minutes;

        if ($elapsed >= $minutes) {
            return null;
        }

        $map = config('auth_security.continent_map', []);
        $fromContinent = $map[strtoupper($lastSuccess->country_code)] ?? null;
        $toContinent = $map[strtoupper($countryCode)] ?? null;

        if ($fromContinent && $toContinent && $fromContinent !== $toContinent) {
            return sprintf(
                'Login de %s após login em %s em %d min (continentes %s → %s)',
                $countryCode,
                $lastSuccess->country_code,
                $elapsed,
                $fromContinent,
                $toContinent
            );
        }

        return sprintf(
            'Login de %s após login em %s em %d min',
            $countryCode,
            $lastSuccess->country_code,
            $elapsed
        );
    }

    public function looksAutomated(Request $request): bool
    {
        $ua = Str::lower((string) $request->userAgent());

        if ($ua === '') {
            return true;
        }

        $botSignatures = [
            'headlesschrome', 'phantomjs', 'selenium', 'puppeteer',
            'playwright', 'webdriver', 'python-requests', 'curl/', 'wget/',
            'scrapy', 'httpclient', 'go-http-client',
        ];

        foreach ($botSignatures as $signature) {
            if (str_contains($ua, $signature)) {
                return true;
            }
        }

        if (! $request->hasHeader('Accept')) {
            return true;
        }

        if (! $request->hasHeader('Accept-Language')) {
            return true;
        }

        $accept = Str::lower((string) $request->header('Accept'));
        if (! str_contains($accept, 'text/html') && ! str_contains($accept, 'application/json') && ! str_contains($accept, '*/*')) {
            return true;
        }

        if (str_contains($ua, 'chrome') && ! $request->hasHeader('Sec-CH-UA') && ! app()->environment('local', 'testing')) {
            return true;
        }

        return false;
    }

    private function resolveCountryCode(Request $request): ?string
    {
        $candidates = [
            $request->header('CF-IPCountry'),
            $request->header('X-Country-Code'),
        ];

        foreach ($candidates as $code) {
            if (is_string($code) && preg_match('/^[A-Z]{2}$/i', $code)) {
                return strtoupper($code);
            }
        }

        return null;
    }

    private function userAgentHash(Request $request): string
    {
        return hash('sha256', (string) $request->userAgent());
    }

    private function ipRateKey(Request $request): string
    {
        return 'auth:ip-rate:'.(string) $request->ip();
    }

    private function ipBlockKey(Request $request): string
    {
        return 'auth:ip-block:'.(string) $request->ip();
    }
}
