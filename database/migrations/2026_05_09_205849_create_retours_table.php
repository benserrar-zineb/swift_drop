<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retours', function (Blueprint $table) {
            $table->id();
            $table->string('code_retour')->unique();
            $table->foreignId('commercant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('commande_id')->constrained('commandes')->onDelete('cascade');
            $table->foreignId('ville_id')->constrained('villes')->onDelete('cascade');
            $table->enum('type', ['domicile', 'entrepot'])->default('domicile');
            $table->string('nom');
            $table->string('telephone');
            $table->string('adresse')->nullable();
            $table->text('note')->nullable();
            $table->enum('statut', ['en_attente', 'confirme', 'retourne', 'annule'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retours');
    }
};