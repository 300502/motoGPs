<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MotoRoute;
use App\Models\Spot;
use Illuminate\Database\Capsule\Manager as DB;
use RiderCore\Auth;
use RiderCore\Controller;
use RiderCore\Request;
use RiderCore\Response;
use RiderCore\Validator;

class ExploreController extends Controller
{
    private const SPOT_CATEGORIES = [
        'workshop'  => 'Taller de confianza',
        'food'      => 'Comida / Parada',
        'lodging'   => 'Posada moto-friendly',
        'gas'       => 'Bomba de gasolina',
        'viewpoint' => 'Mirador / Punto',
    ];

    private const ROUTE_DIFFICULTIES = [
        'suave'   => 'Suave (Asfalto)',
        'curvas'  => 'Curvas / Montaña',
        'trocha'  => 'Trocha / Off-road',
    ];

    public function index(Request $request, Response $response): void
    {
        $query = $request->getBody();
        $category = is_string($query['category'] ?? null) ? trim($query['category']) : 'all';
        $search = is_string($query['q'] ?? null) ? trim($query['q']) : '';

        $spotsQuery = DB::table('spots')
            ->join('users', 'users.id', '=', 'spots.user_id')
            ->select(['spots.*', 'users.nickname as author'])
            ->orderBy('spots.created_at', 'desc')
            ->limit(60);

        if ($category !== 'all' && array_key_exists($category, self::SPOT_CATEGORIES)) {
            $spotsQuery->where('spots.category', '=', $category);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $spotsQuery->where(function ($q) use ($like) {
                $q->where('spots.name', 'LIKE', $like)
                  ->orWhere('spots.city', 'LIKE', $like)
                  ->orWhere('spots.description', 'LIKE', $like);
            });
        }

        $routesQuery = DB::table('moto_routes')
            ->join('users', 'users.id', '=', 'moto_routes.user_id')
            ->select(['moto_routes.*', 'users.nickname as author'])
            ->orderBy('moto_routes.created_at', 'desc')
            ->limit(60);

        if ($search !== '') {
            $like = '%' . $search . '%';
            $routesQuery->where(function ($q) use ($like) {
                $q->where('moto_routes.title', 'LIKE', $like)
                  ->orWhere('moto_routes.origin', 'LIKE', $like)
                  ->orWhere('moto_routes.destination', 'LIKE', $like);
            });
        }

        $this->render('explore', [
            'user'         => Auth::user(),
            'spots'        => $spotsQuery->get(),
            'routes'       => $routesQuery->get(),
            'categories'   => self::SPOT_CATEGORIES,
            'difficulties' => self::ROUTE_DIFFICULTIES,
            'activeCat'    => $category,
            'searchQuery'  => $search,
        ]);
    }

    public function storeSpot(Request $request, Response $response): void
    {
        $body = $request->getBody();

        $data = [
            'name'            => is_string($body['name'] ?? null) ? trim($body['name']) : '',
            'category'        => is_string($body['category'] ?? null) ? trim($body['category']) : '',
            'city'            => is_string($body['city'] ?? null) ? trim($body['city']) : '',
            'address'         => is_string($body['address'] ?? null) ? trim($body['address']) : '',
            'phone'           => is_string($body['phone'] ?? null) ? trim($body['phone']) : '',
            'payment_methods' => is_string($body['payment_methods'] ?? null) ? trim($body['payment_methods']) : '',
            'description'     => is_string($body['description'] ?? null) ? trim($body['description']) : '',
        ];

        $lat = filter_var($body['latitude'] ?? null, FILTER_VALIDATE_FLOAT);
        $lng = filter_var($body['longitude'] ?? null, FILTER_VALIDATE_FLOAT);

        $validator = new Validator();
        $errors = $validator->validate($data, [
            'name'            => 'required|min:2|max:120',
            'city'            => 'required|min:2|max:80',
            'address'         => 'max:200',
            'phone'           => 'max:30',
            'payment_methods' => 'max:120',
            'description'     => 'max:300',
        ]);

        if (!array_key_exists($data['category'], self::SPOT_CATEGORIES)) {
            $errors['category'] = 'Categoría no válida.';
        }
        if ($lat === false || $lng === false || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $errors['coords'] = 'Coordenadas inválidas.';
        }

        if (!empty($errors)) {
            $response->json(['status' => 'error', 'message' => 'Revisa los datos del local.', 'errors' => $errors], 422);
            return;
        }

        $spot = new Spot();
        $spot->user_id = Auth::id();
        $spot->name = $data['name'];
        $spot->category = $data['category'];
        $spot->city = $data['city'];
        $spot->address = $data['address'] !== '' ? $data['address'] : null;
        $spot->phone = $data['phone'] !== '' ? $data['phone'] : null;
        $spot->payment_methods = $data['payment_methods'] !== '' ? $data['payment_methods'] : null;
        $spot->description = $data['description'] !== '' ? $data['description'] : null;
        $spot->latitude = round((float) $lat, 7);
        $spot->longitude = round((float) $lng, 7);
        $spot->save();

        $response->json(['status' => 'success', 'message' => 'Local publicado.', 'spot' => $spot], 201);
    }

    public function storeRoute(Request $request, Response $response): void
    {
        $body = $request->getBody();

        $data = [
            'title'       => is_string($body['title'] ?? null) ? trim($body['title']) : '',
            'origin'      => is_string($body['origin'] ?? null) ? trim($body['origin']) : '',
            'destination' => is_string($body['destination'] ?? null) ? trim($body['destination']) : '',
            'difficulty'  => is_string($body['difficulty'] ?? null) ? trim($body['difficulty']) : 'suave',
            'description' => is_string($body['description'] ?? null) ? trim($body['description']) : '',
        ];

        $distance = filter_var($body['distance_km'] ?? null, FILTER_VALIDATE_FLOAT);
        $lat = filter_var($body['dest_latitude'] ?? null, FILTER_VALIDATE_FLOAT);
        $lng = filter_var($body['dest_longitude'] ?? null, FILTER_VALIDATE_FLOAT);

        $validator = new Validator();
        $errors = $validator->validate($data, [
            'title'       => 'required|min:3|max:120',
            'origin'      => 'required|min:2|max:100',
            'destination' => 'required|min:2|max:100',
            'description' => 'max:400',
        ]);

        if (!array_key_exists($data['difficulty'], self::ROUTE_DIFFICULTIES)) {
            $errors['difficulty'] = 'Dificultad no válida.';
        }
        if ($lat === false || $lng === false || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $errors['coords'] = 'Coordenadas de destino inválidas.';
        }

        if (!empty($errors)) {
            $response->json(['status' => 'error', 'message' => 'Revisa los datos de la ruta.', 'errors' => $errors], 422);
            return;
        }

        $route = new MotoRoute();
        $route->user_id = Auth::id();
        $route->title = $data['title'];
        $route->origin = $data['origin'];
        $route->destination = $data['destination'];
        $route->distance_km = ($distance !== false && $distance > 0) ? round((float) $distance, 1) : null;
        $route->difficulty = $data['difficulty'];
        $route->description = $data['description'] !== '' ? $data['description'] : null;
        $route->dest_latitude = round((float) $lat, 7);
        $route->dest_longitude = round((float) $lng, 7);
        $route->save();

        $response->json(['status' => 'success', 'message' => 'Ruta publicada.', 'route' => $route], 201);
    }
}
