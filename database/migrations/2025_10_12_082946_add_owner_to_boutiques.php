<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOwnerToBoutiques extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void {
        Schema::table('boutiques', function (Blueprint $table) {
            if (!Schema::hasColumn('boutiques','owner_id')) {
                $table->unsignedBigInteger('owner_id')->nullable()->after('nom');
                $table->foreign('owner_id')->references('id')->on('users')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void {
        Schema::table('boutiques', function (Blueprint $table) {
            if (Schema::hasColumn('boutiques','owner_id')) {
                $table->dropForeign(['owner_id']);
                $table->dropColumn('owner_id');
            }
        });
    }
}
