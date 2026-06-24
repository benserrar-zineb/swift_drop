<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('ville')->nullable()->after('adresse');
            $table->string('nom_banque')->nullable()->after('ville');
            $table->string('numero_compte')->nullable()->after('nom_banque');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ville', 'nom_banque', 'numero_compte']);
        });
    }
};