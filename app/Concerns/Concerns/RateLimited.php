<?php

namespace App\Concerns\Concerns;

use Illuminate\Support\Str;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

trait RateLimited
{
    use Notification;
    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(string $monitor, string|null $key = null, int $attempts = 3): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(monitor: $monitor), maxAttempts: $attempts)) {
            return;
        }
        event(new Lockout(request()));
        $seconds = RateLimiter::availableIn($this->throttleKey(monitor: $monitor));
        $this->warning(title: 'Request Suspended', message: "Too many login attempts. Please try again in {$seconds} seconds.");
        $error = is_null($key) ? [] : [
            $key => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ];
        throw ValidationException::withMessages($error);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(string $monitor): string
    {
        return Str::transliterate(Str::lower($monitor) . '|' . request()->ip());
    }

    protected function limiterClear(string $monitor)
    {
        return  RateLimiter::clear($this->throttleKey(monitor: $monitor));
    }

    protected function limiterHit(string $monitor)
    {
        return RateLimiter::hit($this->throttleKey(monitor: $monitor));
    }
}
