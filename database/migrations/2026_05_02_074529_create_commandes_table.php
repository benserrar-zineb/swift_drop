<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande')->unique();
            $table->foreignId('commercant_id')->constrained('users');
            $table->foreignId('livreur_id')->nullable()->constrained('users');
            $table->foreignId('ville_id')->constrained('villes');
            $table->string('nom_client');
            $table->string('telephone_client');
            $table->string('adresse_client');
            $table->text('description_colis')->nullable();
            $table->decimal('montant', 10, 2);
            $table->decimal('prix_livraison', 8, 2);
            $table->decimal('total', 10, 2);
            $table->enum('statut', [
                'en_attente', 'confirmee', 'affectee',
                'ramassee', 'en_cours', 'livree',
                'annulee', 'refusee', 'retournee'
            ])->default('en_attente');
            $table->text('remarque')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};