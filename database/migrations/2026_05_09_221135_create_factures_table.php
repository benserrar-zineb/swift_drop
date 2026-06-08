<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero_facture')->unique();
            $table->foreignId('commercant_id')->constrained('users')->onDelete('cascade');
            $table->decimal('montant_total', 10, 2)->default(0);
            $table->decimal('frais_livraison', 10, 2)->default(0);
            $table->decimal('net_a_payer', 10, 2)->default(0);
            $table->integer('nombre_colis')->default(0);
            $table->integer('colis_livres')->default(0);
            $table->integer('colis_retournes')->default(0);
            $table->enum('statut', ['en_attente', 'payee', 'annulee'])->default('en_attente');
            $table->date('date_facture');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};