<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('
            CREATE TABLE produit_variantes (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                produit_id BIGINT UNSIGNED NOT NULL,
                taille VARCHAR(50) NULL,
                couleur VARCHAR(50) NULL,
                stock INT DEFAULT 0,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
            )
        ');
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS produit_variantes');
    }
};