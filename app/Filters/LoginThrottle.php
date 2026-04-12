<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Blocks login when an IP has too many failed attempts (see Events + failedLogin).
 */
class LoginThrottle implements FilterInterface
{
    public const CACHE_KEY_PREFIX = 'login_fail_';

    public const MAX_FAILURES = 5;

    /** Seconds until the failure counter expires (lockout window). */
    public const LOCKOUT_TTL = 900;

    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return;
        }

        $ip = $request->getIPAddress();
        $key = self::CACHE_KEY_PREFIX . md5($ip);

        if ((int) cache()->get($key) >= self::MAX_FAILURES) {
            return service('response')
                ->setStatusCode(429)
                ->setBody(esc(lang('Auth.throttled', [self::LOCKOUT_TTL])));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void
    {
    }
}
