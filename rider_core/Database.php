<?php

namespace RiderCore;

use Illuminate\Database\Capsule\Manager as Capsule;
use PDO;

class Database
{
    private static ?Capsule $capsule = null;

    public static function init(): void
    {
        if (self::$capsule === null) {
            $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
            $port = $_ENV['DB_PORT'] ?? '3306';
            $rawDbName = $_ENV['DB_NAME'] ?? 'app_db';
            $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $rawDbName);
            if ($dbName === '') {
                throw new \RuntimeException('Invalid DB_NAME configuration.');
            }
            $user = $_ENV['DB_USER'] ?? 'root';
            $password = $_ENV['DB_PASS'] ?? '';

            // 1. Auto-crear base de datos si no existe
            try {
                $initPdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $initPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            } catch (\Exception $e) {
                // Silencioso si no tiene permisos globales
            }

            // 2. Inicializar Eloquent ORM Capsule
            self::$capsule = new Capsule();
            self::$capsule->addConnection([
                'driver'    => 'mysql',
                'host'      => $host,
                'port'      => $port,
                'database'  => $dbName,
                'username'  => $user,
                'password'  => $password,
                'charset'   => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix'    => '',
                'options'   => [
                    PDO::ATTR_EMULATE_PREPARES => false,
                ],
            ]);

            self::$capsule->setAsGlobal();
            self::$capsule->bootEloquent();
        }
    }

    public static function connect(): PDO
    {
        self::init();
        return self::$capsule->getConnection()->getPdo();
    }
}
