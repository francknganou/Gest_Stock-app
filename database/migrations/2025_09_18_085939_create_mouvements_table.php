<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('mouvements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('article_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('boutique_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            // magasin_id facultatif (sortie/retour vers un magasin central ou autre entrepôt)
            $table->foreignId('magasin_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();

            $table->enum('type', ['entree','sortie','retour']);
            $table->unsignedInteger('quantite');

            // optionnel : tracer qui a créé le mouvement
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvements');
    }
};