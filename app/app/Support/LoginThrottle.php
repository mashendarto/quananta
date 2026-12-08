<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The one place that decides how the login form is throttled.
 *
 * `ThrottleRequests` charges every request before the controller runs, so a
 * successful login used to consume quota and five requests per minute from
 * anywhere could keep the real admin answering 429 — a cheap account lockout.
 * The bucket therefore has to be charged by hand, only after a password has
 * actually been rejected.
 *
 * The bucket list still comes from `RateLimiter::for('login', ...)` in
 * AppServiceProvider; this class only reads it. That keeps the key shape in one
 * place: the limiter definition and the code that writes to the cache can never
 * disagree about which email or address they are counting.
 *
 * `ThrottleRequests` hashes a named limiter's key as `md5($name.$key)` before
 * it touches the cache. The same hash is reproduced here so that re-adding
 * `throttle:login` to the route later would share these buckets instead of
 * silently counting a second, separate set.
 */
final class LoginThrottle
{
    private const LIMITER = 'login';

    /**
     * The buckets the `login` limiter defines for this request (address and
     * email). Wrapped so an accidental `Response` or `Unlimited` from a future
     * change does not blow up the controller.
     *
     * @return list<Limit>
     */
    public static function limits(Request $request): array
    {
        $limiter = RateLimiter::limiter(self::LIMITER);

        if ($limiter === null) {
            return [];
        }

        return array_values(
            Collection::wrap($limiter($request))
                ->filter(fn ($limit): bool => $limit instanceof Limit)
                ->all()
        );
    }

    /**
     * Throw a 429 before the password is even compared. This is the accepted
     * account-lockout trade-off (OWASP ASVS 2.2.1): five wrong passwords block
     * the account for a minute, including for the real owner. The operator path
     * out is `php artisan admin:unlock-login <email>`.
     */
    public static function check(Request $request): void
    {
        foreach (self::limits($request) as $limit) {
            $key = self::key($limit);

            if (RateLimiter::tooManyAttempts($key, $limit->maxAttempts)) {
                throw self::exhausted($key, $limit->maxAttempts);
            }
        }
    }

    /**
     * Charge the buckets. Called only when the password was rejected, so a
     * correct login never spends anyone's quota.
     */
    public static function hit(Request $request): void
    {
        foreach (self::limits($request) as $limit) {
            RateLimiter::hit(self::key($limit), $limit->decaySeconds);
        }
    }

    /**
     * A successful login proves the password, so both the account and the
     * address bucket are reset. Clearing the address bucket matters for offices
     * behind one NAT: without it, normal successful logins would slowly use up
     * the shared address budget and lock everyone out.
     */
    public static function clear(Request $request): void
    {
        foreach (self::limits($request) as $limit) {
            RateLimiter::clear(self::key($limit));
        }
    }

    /**
     * Operator recovery for the accepted account-lockout trade-off. Returns the
     * number of buckets that actually had attempts, so `admin:unlock-login` can
     * distinguish "I cleared it" from "there was nothing to clear" instead of
     * reporting success either way.
     *
     * The pending two-factor bucket is cleared too: after five wrong passwords
     * the account is locked at the challenge step, and an operator who already
     * proved the account is legitimate should not have to wait out a second
     * one-minute window keyed on a user id the operator cannot see.
     */
    public static function clearForEmail(string $email): int
    {
        $cleared = self::forget(self::LIMITER, self::emailKey($email));
        $user = User::where('email', $email)->first();

        if ($user !== null) {
            $cleared += self::forget('two-factor', '2fa-user:'.$user->getKey());
        }

        return $cleared;
    }

    /**
     * The cache key for the email bucket, resolved through the `login` limiter
     * so a change to the limiter definition cannot leave the operator command
     * clearing a key that no request writes to.
     */
    private static function emailKey(string $email): string
    {
        $wanted = 'email:'.Str::lower(trim($email));
        $request = Request::create('/admin/login', 'POST', ['email' => $email]);

        foreach (self::limits($request) as $limit) {
            if ($limit->key === $wanted) {
                return $limit->key;
            }
        }

        throw new RuntimeException(
            "The login limiter has no email bucket for [{$wanted}]; refusing to clear an unknown key."
        );
    }

    private static function key(Limit $limit): string
    {
        return self::keyFor(self::LIMITER, $limit->key);
    }

    /**
     * `ThrottleRequests` hashes a named limiter's key as `md5($name.$key)`.
     * Reproducing it here is what makes a manual hit visible to the middleware
     * (and vice versa) instead of creating a parallel, ineffective bucket.
     */
    private static function keyFor(string $limiterName, string $rawKey): string
    {
        return md5($limiterName.$rawKey);
    }

    /**
     * @return int 1 when the bucket had attempts and was cleared, 0 otherwise.
     */
    private static function forget(string $limiterName, string $rawKey): int
    {
        $key = self::keyFor($limiterName, $rawKey);

        if (RateLimiter::attempts($key) <= 0) {
            return 0;
        }

        RateLimiter::clear($key);

        return 1;
    }

    /**
     * Mirror the headers `ThrottleRequests` would attach, so a caller and a
     * browser see the same 429 contract whether the limit came from middleware
     * or from the controller.
     */
    private static function exhausted(string $key, int $maxAttempts): ThrottleRequestsException
    {
        $retryAfter = RateLimiter::availableIn($key);

        return new ThrottleRequestsException('Too Many Attempts.', null, [
            'Retry-After' => $retryAfter,
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => 0,
            'X-RateLimit-Reset' => Carbon::now()->addSeconds($retryAfter)->getTimestamp(),
        ]);
    }
}
