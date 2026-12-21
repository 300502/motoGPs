<?php

declare(strict_types=1);

namespace App\Middlewares;

use RiderCore\Auth;
use RiderCore\MiddlewareInterface;
use RiderCore\Request;
use RiderCore\Response;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, Response $response, ?string $param = null): bool
    {
        if (!Auth::check()) {
            if (str_starts_with($request->getPath(), '/api/')) {
                $response->json(['status' => 'error', 'message' => 'No autenticado.'], 401);
            } else {
                $response->redirect(base_url('login'));
            }
            return false;
        }

        return true;
    }
}
