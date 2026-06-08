<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retours', function (Blueprint $table) {
            // Livreur affecté pour récupérer le colis
            $table->foreignId('livreur_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Nouveau statut au_depot entre confirme et retourne
            // On doit modifier l'enum existant
            $table->enum('statut', [
                'en_attente',
                'confirme',
                'en_cours',      // livreur va récupérer
                'au_depot',      // colis arrivé au dépôt
                'retourne',      // commerçant a récupéré
                'annule'
            ])->default('en_attente')->change();
        });
    }

    public function down(): void
    {
        Schema::table('retours', function (Blueprint $table) {
            $table->dropForeign(['livreur_id']);
            $table->dropColumn('livreur_id');
            $table->enum('statut', ['en_attente', 'confirme', 'retourne', 'annule'])
                  ->default('en_attente')->change();
        });
    }
};