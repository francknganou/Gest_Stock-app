<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'expediteur_id')) {
                $table->unsignedBigInteger('expediteur_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('messages', 'destinataire_id')) {
                $table->unsignedBigInteger('destinataire_id')->nullable()->after('expediteur_id');
            }
        });

        // 2) S’assurer que les colonnes sont bien NULLABLE (sans doctrine/dbal)
        DB::statement('ALTER TABLE messages MODIFY COLUMN expediteur_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE messages MODIFY COLUMN destinataire_id BIGINT UNSIGNED NULL');

        // 3) Retirer d’éventuelles FKs existantes (si elles existent déjà)
        try { Schema::table('messages', fn (Blueprint $t) => $t->dropForeign('messages_expediteur_id_foreign')); } catch (\Throwable $e) {}
        try { Schema::table('messages', fn (Blueprint $t) => $t->dropForeign('messages_destinataire_id_foreign')); } catch (\Throwable $e) {}

        // 4) Nettoyer les id orphelins (maintenant que les colonnes acceptent NULL)
        DB::statement("
            UPDATE messages m
            LEFT JOIN users u ON u.id = m.expediteur_id
            SET m.expediteur_id = NULL
            WHERE m.expediteur_id IS NOT NULL AND u.id IS NULL
        ");
        DB::statement("
            UPDATE messages m
            LEFT JOIN users u ON u.id = m.destinataire_id
            SET m.destinataire_id = NULL
            WHERE m.destinataire_id IS NOT NULL AND u.id IS NULL
        ");

        // 5) (Re)poser les FKs avec ON DELETE SET NULL
        Schema::table('messages', function (Blueprint $table) {
            $table->foreign('expediteur_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('destinataire_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // Supprimer les FKs
        try { Schema::table('messages', fn (Blueprint $t) => $t->dropForeign('messages_expediteur_id_foreign')); } catch (\Throwable $e) {}
        try { Schema::table('messages', fn (Blueprint $t) => $t->dropForeign('messages_destinataire_id_foreign')); } catch (\Throwable $e) {}

        // (Optionnel) Repasser en NOT NULL si tu veux revenir en arrière
        // DB::statement('ALTER TABLE messages MODIFY COLUMN expediteur_id BIGINT UNSIGNED NOT NULL');
        // DB::statement('ALTER TABLE messages MODIFY COLUMN destinataire_id BIGINT UNSIGNED NOT NULL');
    }
};
