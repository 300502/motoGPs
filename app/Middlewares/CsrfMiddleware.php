<?php

declare(strict_types=1);

namespace App\Middlewares;

use RiderCore\Csrf;
use RiderCore\MiddlewareInterface;
use RiderCore\Request;
use RiderCore\Response;

class CsrfMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Response $response, ?string $param = null): bool
    {
        $body = $request->getBody();
        $token = $body['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

        if (!is_string($token) || !Csrf::validate($token)) {
            $response->json([
                'status'  => 'error',
                'message' => 'Token CSRF inválido o expirado. Recarga la página.',
            ], 419);
            return false;
        }

        return true;
    }
}
