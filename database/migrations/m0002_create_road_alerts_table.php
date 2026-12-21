<?php

use RiderCore\Database;

class m0002_create_road_alerts_table
{
    public function up(): void
    {
        $db = Database::connect();
        $sql = "CREATE TABLE IF NOT EXISTS road_alerts (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            type VARCHAR(30) NOT NULL,
            description VARCHAR(200) NULL,
            latitude DECIMAL(10, 7) NOT NULL,
            longitude DECIMAL(10, 7) NOT NULL,
            confirmations INT UNSIGNED NOT NULL DEFAULT 1,
            status VARCHAR(20) NOT NULL DEFAULT 'active',
            expires_at TIMESTAMP NOT NULL,
            created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_alerts_active_exp (status, expires_at),
            INDEX idx_alerts_coords (latitude, longitude),
            CONSTRAINT fk_road_alerts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $db->exec($sql);
    }

    public function down(): void
    {
        $db = Database::connect();
        $db->exec("DROP TABLE IF EXISTS road_alerts;");
    }
}
