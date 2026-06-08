<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('produits')) {
            Schema::create('produits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('commande_id')->constrained()->onDelete('cascade');
                $table->string('nom');
                $table->integer('quantite')->default(1);
                $table->string('image')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('produits', function (Blueprint $table) {
                if (!Schema::hasColumn('produits', 'commande_id')) {
                    $table->foreignId('commande_id')->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('produits', 'nom')) {
                    $table->string('nom');
                }
                if (!Schema::hasColumn('produits', 'quantite')) {
                    $table->integer('quantite')->default(1);
                }
                if (!Schema::hasColumn('produits', 'image')) {
                    $table->string('image')->nullable();
                }
            });
        }
    }
    public function down(): void {
        Schema::dropIfExists('produits');
    }
};
