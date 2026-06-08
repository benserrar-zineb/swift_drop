<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ramassages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commercant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('livreur_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('adresse');
            $table->foreignId('ville_id')->constrained('villes')->onDelete('cascade');
            $table->date('date_souhaitee');
            $table->text('remarque')->nullable();
            $table->enum('statut', ['en_attente', 'confirme', 'ramasse', 'annule'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ramassages');
    }
};