<?php

use RiderCore\Database;

class m0004_create_moto_routes_table
{
    public function up(): void
    {
        $db = Database::connect();
        $sql = "CREATE TABLE IF NOT EXISTS moto_routes (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            title VARCHAR(120) NOT NULL,
            origin VARCHAR(100) NOT NULL,
            destination VARCHAR(100) NOT NULL,
            distance_km DECIMAL(7, 1) NULL,
            difficulty VARCHAR(30) NOT NULL DEFAULT 'suave',
            description VARCHAR(400) NULL,
            dest_latitude DECIMAL(10, 7) NOT NULL,
            dest_longitude DECIMAL(10, 7) NOT NULL,
            created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_routes_diff (difficulty),
            CONSTRAINT fk_moto_routes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $db->exec($sql);
    }

    public function down(): void
    {
        $db = Database::connect();
        $db->exec("DROP TABLE IF EXISTS moto_routes;");
    }
}
