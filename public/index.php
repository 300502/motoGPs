<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use RiderCore\App;

$rootDir = dirname(__DIR__);

$dotenv = Dotenv::createImmutable($rootDir);
$dotenv->load();

$app = new App($rootDir);

$app->router->registerMiddlewareAliases([
    'auth'     => \App\Middlewares\AuthMiddleware::class,
    'guest'    => \App\Middlewares\GuestMiddleware::class,
    'csrf'     => \App\Middlewares\CsrfMiddleware::class,
    'throttle' => \App\Middlewares\ThrottleMiddleware::class,
]);

require_once $rootDir . '/routes/web.php';

$app->run();
