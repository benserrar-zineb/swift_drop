<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insérer les valeurs par défaut du dépôt
        DB::table('settings')->insert([
            ['key' => 'depot_nom',       'value' => 'Dépôt Principal SwiftDrop', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'depot_adresse',   'value' => '',                           'created_at' => now(), 'updated_at' => now()],
            ['key' => 'depot_ville',     'value' => '',                           'created_at' => now(), 'updated_at' => now()],
            ['key' => 'depot_telephone', 'value' => '',                           'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};