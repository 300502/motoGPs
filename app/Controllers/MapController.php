<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoadAlert;
use Illuminate\Database\Capsule\Manager as DB;
use RiderCore\Auth;
use RiderCore\Controller;
use RiderCore\Request;
use RiderCore\Response;

class MapController extends Controller
{
    private const ALLOWED_TYPES = [
        'oil'        => 'Aceite en la vía',
        'pothole'    => 'Hueco / Cráter',
        'landslide'  => 'Derrumbe / Obstáculo',
        'checkpoint' => 'Alcabala / Punto de control',
        'accident'   => 'Accidente',
        'rain'       => 'Lluvia fuerte / Neblina',
    ];

    public function index(Request $request, Response $response): void
    {
        $this->render('dashboard', [
            'user'       => Auth::user(),
            'alertTypes' => self::ALLOWED_TYPES,
        ]);
    }

    public function nearby(Request $request, Response $response): void
    {
        $query = $request->getBody();

        $lat = filter_var($query['lat'] ?? null, FILTER_VALIDATE_FLOAT);
        $lng = filter_var($query['lng'] ?? null, FILTER_VALIDATE_FLOAT);
        $radius = filter_var($query['radius'] ?? 15, FILTER_VALIDATE_FLOAT);

        if ($lat === false || $lng === false || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $response->json(['status' => 'error', 'message' => 'Coordenadas inválidas.'], 422);
            return;
        }

        $radius = ($radius !== false && $radius >= 1 && $radius <= 100) ? (float) $radius : 15.0;

        $haversine = '(6371 * acos(LEAST(1.0, cos(radians(?)) * cos(radians(road_alerts.latitude)) * cos(radians(road_alerts.longitude) - radians(?)) + sin(radians(?)) * sin(radians(road_alerts.latitude)))))';

        $alerts = DB::table('road_alerts')
            ->join('users', 'users.id', '=', 'road_alerts.user_id')
            ->select([
                'road_alerts.id',
                'road_alerts.type',
                'road_alerts.description',
                'road_alerts.latitude',
                'road_alerts.longitude',
                'road_alerts.confirmations',
                'road_alerts.expires_at',
                'road_alerts.created_at',
                'users.nickname as reporter',
            ])
            ->selectRaw("{$haversine} AS distance_km", [$lat, $lng, $lat])
            ->where('road_alerts.status', '=', 'active')
            ->whereRaw('road_alerts.expires_at > NOW()')
            ->having('distance_km', '<=', $radius)
            ->orderBy('distance_km', 'asc')
            ->limit(50)
            ->get();

        $response->json([
            'status' => 'success',
            'alerts' => $alerts,
        ]);
    }

    public function store(Request $request, Response $response): void
    {
        $body = $request->getBody();

        $type = is_string($body['type'] ?? null) ? trim($body['type']) : '';
        $lat = filter_var($body['latitude'] ?? null, FILTER_VALIDATE_FLOAT);
        $lng = filter_var($body['longitude'] ?? null, FILTER_VALIDATE_FLOAT);
        $description = is_string($body['description'] ?? null) ? trim($body['description']) : '';

        if (!array_key_exists($type, self::ALLOWED_TYPES)) {
            $response->json(['status' => 'error', 'message' => 'Tipo de alerta no válido.'], 422);
            return;
        }

        if ($lat === false || $lng === false || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            $response->json(['status' => 'error', 'message' => 'Ubicación GPS inválida.'], 422);
            return;
        }

        if (mb_strlen($description) > 200) {
            $response->json(['status' => 'error', 'message' => 'La descripción no puede superar 200 caracteres.'], 422);
            return;
        }

        $ttlHours = in_array($type, ['pothole', 'landslide'], true) ? 12 : 3;

        $alert = new RoadAlert();
        $alert->user_id = Auth::id();
        $alert->type = $type;
        $alert->description = $description !== '' ? $description : null;
        $alert->latitude = round((float) $lat, 7);
        $alert->longitude = round((float) $lng, 7);
        $alert->confirmations = 1;
        $alert->status = 'active';
        $alert->expires_at = date('Y-m-d H:i:s', time() + ($ttlHours * 3600));
        $alert->save();

        $response->json([
            'status'  => 'success',
            'message' => 'Alerta publicada en la vía.',
            'alert'   => $alert,
        ], 201);
    }

    public function vote(Request $request, Response $response, array $params = []): void
    {
        $id = filter_var($params['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            $response->json(['status' => 'error', 'message' => 'ID inválido.'], 422);
            return;
        }

        $body = $request->getBody();
        $action = is_string($body['action'] ?? null) ? trim($body['action']) : '';
        if (!in_array($action, ['confirm', 'clear'], true)) {
            $response->json(['status' => 'error', 'message' => 'Acción inválida.'], 422);
            return;
        }

        $alert = RoadAlert::where('id', $id)->where('status', 'active')->first();
        if (!$alert) {
            $response->json(['status' => 'error', 'message' => 'La alerta ya no está activa.'], 404);
            return;
        }

        if ($action === 'confirm') {
            $alert->confirmations = $alert->confirmations + 1;
            $newExpiry = max(strtotime((string) $alert->expires_at), time()) + 3600;
            $alert->expires_at = date('Y-m-d H:i:s', $newExpiry);
            $alert->save();

            $response->json(['status' => 'success', 'message' => 'Alerta confirmada.', 'confirmations' => $alert->confirmations]);
            return;
        }

        $alert->status = 'cleared';
        $alert->save();
        $response->json(['status' => 'success', 'message' => 'Alerta marcada como despejada.']);
    }
}
