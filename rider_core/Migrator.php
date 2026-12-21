<?php

namespace RiderCore;

use PDO;

class Migrator
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function applyMigrations(): void
    {
        $this->createMigrationsTable();
        $appliedMigrations = $this->getAppliedMigrations();

        $migrationsDir = App::$ROOT_DIR . '/database/migrations';
        if (!is_dir($migrationsDir)) {
            $this->log("No existe el directorio de migraciones.");
            return;
        }

        $files = scandir($migrationsDir);
        $toApplyMigrations = array_diff($files ?: [], ['.', '..']);
        sort($toApplyMigrations);

        $newMigrations = [];

        foreach ($toApplyMigrations as $migration) {
            if (in_array($migration, $appliedMigrations, true)) {
                continue;
            }

            require_once $migrationsDir . '/' . $migration;
            $className = pathinfo($migration, PATHINFO_FILENAME);
            
            $instance = new $className();
            $this->log("Aplicando migración: {$migration}...");
            $instance->up();
            $this->log("Migración aplicada con éxito: {$migration}");

            $newMigrations[] = $migration;
        }

        if (!empty($newMigrations)) {
            $this->saveMigrations($newMigrations);
        } else {
            $this->log("Todas las migraciones están al día.");
        }
    }

    private function createMigrationsTable(): void
    {
        $this->db->exec("CREATE TABLE IF NOT EXISTS migrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            migration VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;");
    }

    private function getAppliedMigrations(): array
    {
        $stmt = $this->db->query("SELECT migration FROM migrations");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private function saveMigrations(array $migrations): void
    {
        $stmt = $this->db->prepare("INSERT INTO migrations (migration) VALUES (?)");
        foreach ($migrations as $migration) {
            $stmt->execute([$migration]);
        }
    }

    private function log(string $message): void
    {
        echo "[" . date('Y-m-d H:i:s') . "] - " . $message . PHP_EOL;
    }
}
