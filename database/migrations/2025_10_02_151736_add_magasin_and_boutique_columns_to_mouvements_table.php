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
            //
            $table->foreignId('magasin_id')->nullable()->constrained('magasins')->nullOnDelete();
            $table->foreignId('boutique_id')->nullable()->constrained('boutiques')->nullOnDelete();
            // Destination boutique (obligatoire pour "sortie" depuis un magasin)
            $table->foreignId('destination_boutique_id')->nullable()->constrained('boutiques')->nullOnDelete();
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
            //
            $table->dropConstrainedForeignId('destination_boutique_id');
            $table->dropConstrainedForeignId('boutique_id');
            $table->dropConstrainedForeignId('magasin_id');
        });
    }
};
