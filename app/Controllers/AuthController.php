<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use RiderCore\Auth;
use RiderCore\Controller;
use RiderCore\RateLimiter;
use RiderCore\Request;
use RiderCore\Response;
use RiderCore\Security;
use RiderCore\Validator;

class AuthController extends Controller
{
    public function showLogin(Request $request, Response $response): void
    {
        $this->render('auth/login');
    }

    public function showRegister(Request $request, Response $response): void
    {
        $this->render('auth/register');
    }

    public function login(Request $request, Response $response): void
    {
        $body = $request->getBody();

        $email = is_string($body['email'] ?? null) ? mb_strtolower(trim($body['email'])) : '';
        $password = is_string($body['password'] ?? null) ? $body['password'] : '';

        $validator = new Validator();
        $errors = $validator->validate(
            ['email' => $email, 'password' => $password],
            [
                'email'    => 'required|email|max:150',
                'password' => 'required|min:6|max:128',
            ]
        );

        if (!empty($errors)) {
            $response->json([
                'status'  => 'error',
                'message' => 'Datos inválidos.',
                'errors'  => $errors,
            ], 422);
            return;
        }

        // Consulta preparada real vía Eloquent (PDO::ATTR_EMULATE_PREPARES => false)
        // Mensaje genérico para evitar enumeración de usuarios
        if (!Auth::attempt($email, $password)) {
            $response->json([
                'status'  => 'error',
                'message' => 'Credenciales inválidas.',
            ], 401);
            return;
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        RateLimiter::clear('throttle:' . $request->getPath() . ':' . $ip);

        $response->json([
            'status'   => 'success',
            'message'  => 'Bienvenido a la ruta.',
            'redirect' => base_url('dashboard'),
        ]);
    }

    public function register(Request $request, Response $response): void
    {
        $body = $request->getBody();

        $data = [
            'name'             => is_string($body['name'] ?? null) ? trim($body['name']) : '',
            'nickname'         => is_string($body['nickname'] ?? null) ? trim($body['nickname']) : '',
            'email'            => is_string($body['email'] ?? null) ? mb_strtolower(trim($body['email'])) : '',
            'password'         => is_string($body['password'] ?? null) ? $body['password'] : '',
            'password_confirm' => is_string($body['password_confirm'] ?? null) ? $body['password_confirm'] : '',
            'motorcycle'       => is_string($body['motorcycle'] ?? null) ? trim($body['motorcycle']) : '',
            'city'             => is_string($body['city'] ?? null) ? trim($body['city']) : '',
        ];

        $validator = new Validator();
        $errors = $validator->validate($data, [
            'name'             => 'required|min:2|max:120',
            'nickname'         => 'required|min:2|max:60',
            'email'            => 'required|email|max:150|unique:users,email',
            'password'         => 'required|min:8|max:128',
            'password_confirm' => 'required|same:password',
            'motorcycle'       => 'max:120',
            'city'             => 'max:80',
        ]);

        if (!empty($errors)) {
            $response->json([
                'status'  => 'error',
                'message' => 'Revisa los campos del formulario.',
                'errors'  => $errors,
            ], 422);
            return;
        }

        $user = new User();
        $user->name = $data['name'];
        $user->nickname = $data['nickname'];
        $user->email = $data['email'];
        $user->password = Security::hashPassword($data['password']);
        $user->role = 'rider';
        $user->motorcycle = $data['motorcycle'] !== '' ? $data['motorcycle'] : null;
        $user->city = $data['city'] !== '' ? $data['city'] : null;
        $user->save();

        Auth::login($user);

        $response->json([
            'status'   => 'success',
            'message'  => 'Cuenta creada con éxito.',
            'redirect' => base_url('dashboard'),
        ], 201);
    }

    public function logout(Request $request, Response $response): void
    {
        Auth::logout();
        $response->redirect(base_url('login'));
    }
}
