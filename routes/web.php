<?php

declare(strict_types=1);

/** @var \RiderCore\App $app */

use App\Controllers\AuthController;
use App\Controllers\ExploreController;
use App\Controllers\MapController;
use RiderCore\Auth;
use RiderCore\Request;
use RiderCore\Response;

$app->router->get('/', function (Request $request, Response $response) {
    if (Auth::check()) {
        $response->redirect(base_url('dashboard'));
    }
    $response->redirect(base_url('login'));
});

$app->router->get('/login', [AuthController::class, 'showLogin'])
    ->middleware(['guest']);

$app->router->get('/register', [AuthController::class, 'showRegister'])
    ->middleware(['guest']);

$app->router->post('/api/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'csrf', 'throttle:5,60']);

$app->router->post('/api/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'csrf', 'throttle:5,60']);

$app->router->post('/logout', [AuthController::class, 'logout'])
    ->middleware(['auth', 'csrf']);

$app->router->get('/dashboard', [MapController::class, 'index'])
    ->middleware(['auth']);

$app->router->get('/explore', [ExploreController::class, 'index'])
    ->middleware(['auth']);

$app->router->post('/api/spots', [ExploreController::class, 'storeSpot'])
    ->middleware(['auth', 'csrf', 'throttle:10,60']);

$app->router->post('/api/routes', [ExploreController::class, 'storeRoute'])
    ->middleware(['auth', 'csrf', 'throttle:10,60']);

$app->router->get('/api/alerts/nearby', [MapController::class, 'nearby'])
    ->middleware(['auth', 'throttle:60,60']);

$app->router->post('/api/alerts', [MapController::class, 'store'])
    ->middleware(['auth', 'csrf', 'throttle:10,60']);

$app->router->post('/api/alerts/{id}/vote', [MapController::class, 'vote'])
    ->middleware(['auth', 'csrf', 'throttle:20,60']);
