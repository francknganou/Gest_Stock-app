<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            // Supprimer la contrainte FK si elle existe (sinon ignore l'erreur)
            try { $table->dropForeign(['boutique_id']); } catch (\Throwable $e) {}

            // Rendre la colonne nullable
            $table->unsignedBigInteger('boutique_id')->nullable()->change();

            // Recréer la FK en SET NULL si la table boutiques existe
            $table->foreign('boutique_id')
                ->references('id')->on('boutiques')
                ->nullOnDelete(); // ON DELETE SET NULL
        });
    }

    public function down(): void
    {
        Schema::table('employes', function (Blueprint $table) {
            try { $table->dropForeign(['boutique_id']); } catch (\Throwable $e) {}
            $table->unsignedBigInteger('boutique_id')->nullable(false)->change();
            $table->foreign('boutique_id')
                ->references('id')->on('boutiques');
        });
    }
};
