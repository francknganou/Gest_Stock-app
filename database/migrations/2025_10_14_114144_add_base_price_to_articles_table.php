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
    public function up(): void {
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles','base_price')) {
                $table->decimal('base_price', 12, 2)->nullable()->after('nom'); // ou 'designation'
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void {
        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasColumn('articles','base_price')) {
                $table->dropColumn('base_price');
            }
        });
    }
};
