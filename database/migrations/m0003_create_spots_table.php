<?php

use RiderCore\Database;

class m0003_create_spots_table
{
    public function up(): void
    {
        $db = Database::connect();
        $sql = "CREATE TABLE IF NOT EXISTS spots (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            name VARCHAR(120) NOT NULL,
            category VARCHAR(30) NOT NULL,
            city VARCHAR(80) NOT NULL,
            address VARCHAR(200) NULL,
            phone VARCHAR(30) NULL,
            payment_methods VARCHAR(120) NULL,
            description VARCHAR(300) NULL,
            latitude DECIMAL(10, 7) NOT NULL,
            longitude DECIMAL(10, 7) NOT NULL,
            created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_spots_cat_city (category, city),
            CONSTRAINT fk_spots_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $db->exec($sql);
    }

    public function down(): void
    {
        $db = Database::connect();
        $db->exec("DROP TABLE IF EXISTS spots;");
    }
}
