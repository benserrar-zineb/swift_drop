<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retours', function (Blueprint $table) {
           
            $table->foreignId('livreur_id')->nullable()->constrained('users')->nullOnDelete();
          
            $table->enum('statut', [
                'en_attente',
                'confirme',
                'en_cours',      
                'au_depot',    
                'retourne',      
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