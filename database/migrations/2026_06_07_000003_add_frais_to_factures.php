<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE factures ADD COLUMN frais_packaging DECIMAL(10,2) DEFAULT 0 AFTER frais_livraison');
        DB::statement('ALTER TABLE factures ADD COLUMN frais_ramassage DECIMAL(10,2) DEFAULT 0 AFTER frais_packaging');
        DB::statement('ALTER TABLE factures ADD COLUMN frais_divers DECIMAL(10,2) DEFAULT 0 AFTER frais_ramassage');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE factures DROP COLUMN frais_packaging');
        DB::statement('ALTER TABLE factures DROP COLUMN frais_ramassage');
        DB::statement('ALTER TABLE factures DROP COLUMN frais_divers');
    }
};