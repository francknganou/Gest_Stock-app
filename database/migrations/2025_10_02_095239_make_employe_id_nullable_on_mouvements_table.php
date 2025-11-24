<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            // On retire la contrainte si elle existe (sinon ignore l’erreur)
            try { $table->dropForeign(['boutique_id']); } catch (\Throwable $e) {}

            // Rendre la colonne nullable
            $table->unsignedBigInteger('boutique_id')->nullable()->change();

            // (Re)créer la contrainte avec NULL ON DELETE (facultatif)
            $table->foreign('boutique_id')
                ->references('id')->on('boutiques')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            try { $table->dropForeign(['boutique_id']); } catch (\Throwable $e) {}

            // Revenir à NOT NULL (attention: échouera si des lignes ont boutique_id = NULL)
            $table->unsignedBigInteger('boutique_id')->nullable(false)->change();

            $table->foreign('boutique_id')
                ->references('id')->on('boutiques');
        });
    }
};
