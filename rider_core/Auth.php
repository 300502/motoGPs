<?php

namespace RiderCore;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use RuntimeException;

class Auth
{
    private static string $sessionKey = 'rider_user_id';
    private static string $userModel = 'App\\Models\\User';
    private static ?EloquentModel $currentUser = null;

    public static function setUserModel(string $modelClass): void
    {
        self::$userModel = $modelClass;
        self::$currentUser = null;
    }

    public static function setSessionKey(string $key): void
    {
        self::$sessionKey = $key;
    }

    private static function resolveUserModel(): string
    {
        if (!class_exists(self::$userModel)) {
            throw new RuntimeException("Auth user model '" . self::$userModel . "' not found.");
        }

        return self::$userModel;
    }

    public static function attempt(string $email, string $password): bool
    {
        $model = self::resolveUserModel();
        $user = $model::where('email', $email)->first();

        if (!$user) {
            return false;
        }

        if (!Security::verifyPassword($password, $user->password)) {
            return false;
        }

        self::login($user);
        return true;
    }

    public static function login(EloquentModel $user): void
    {
        Session::regenerate();
        Session::set(self::$sessionKey, $user->getKey());
        self::$currentUser = $user;
    }

    public static function logout(): void
    {
        Session::remove(self::$sessionKey);
        Session::destroy();
        self::$currentUser = null;
    }

    public static function check(): bool
    {
        return Session::has(self::$sessionKey);
    }

    public static function id(): ?int
    {
        $id = Session::get(self::$sessionKey);
        return $id !== null ? (int) $id : null;
    }

    public static function user(): ?EloquentModel
    {
        if (self::$currentUser !== null) {
            return self::$currentUser;
        }

        $id = self::id();
        if ($id) {
            $model = self::resolveUserModel();
            self::$currentUser = $model::find($id);
            return self::$currentUser;
        }

        return null;
    }
}
