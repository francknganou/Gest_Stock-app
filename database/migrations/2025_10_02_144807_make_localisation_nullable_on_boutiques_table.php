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
        // passe la colonne en NULL
        DB::statement('ALTER TABLE boutiques MODIFY localisation VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // revient à NOT NULL (attention si des NULL existent déjà)
        DB::statement('ALTER TABLE boutiques MODIFY localisation VARCHAR(255) NOT NULL');
    }
};
