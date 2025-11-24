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
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories','nom')) {
                $table->string('nom')->unique()->after('id');
            }
            if (!Schema::hasColumn('categories','description')) {
                $table->text('description')->nullable()->after('nom');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories','description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('categories','nom')) {
                $table->dropUnique('categories_nom_unique'); // si nécessaire
                $table->dropColumn('nom');
            }
        });
    }
};
