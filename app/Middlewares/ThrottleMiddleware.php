<?php

declare(strict_types=1);

namespace App\Middlewares;

use RiderCore\MiddlewareInterface;
use RiderCore\RateLimiter;
use RiderCore\Request;
use RiderCore\Response;

class ThrottleMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Response $response, ?string $param = null): bool
    {
        $maxAttempts = 5;
        $decaySeconds = 60;

        if ($param && str_contains($param, ',')) {
            [$max, $decay] = explode(',', $param, 2);
            $maxAttempts = max(1, (int) $max);
            $decaySeconds = max(1, (int) $decay);
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $key = 'throttle:' . $request->getPath() . ':' . $ip;

        if (!RateLimiter::check($key, $maxAttempts, $decaySeconds)) {
            $response->json([
                'status'  => 'error',
                'message' => 'Demasiados intentos. Espera un minuto antes de volver a intentar.',
            ], 429);
            return false;
        }

        return true;
    }
}
