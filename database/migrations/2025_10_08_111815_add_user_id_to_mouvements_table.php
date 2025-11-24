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
        Schema::table('mouvements', function (Blueprint $table) {
            // nullable pour éviter les soucis avec des lignes existantes
            $table->foreignId('user_id')
                    ->nullable()
                    ->after('magasin_id')
                    ->constrained()       // référence users.id
                    ->cascadeOnUpdate()
                    ->nullOnDelete();     // si user supprimé -> user_id = null
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('mouvements', function (Blueprint $table) {
            // suivant ta version, tu peux faire :
            $table->dropConstrainedForeignId('user_id');
            // ou: $table->dropForeign(['user_id']); $table->dropColumn('user_id');
        });
    }
};
