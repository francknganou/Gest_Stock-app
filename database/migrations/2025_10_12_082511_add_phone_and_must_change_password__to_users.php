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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users','phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users','role')) {
                $table->string('role')->default('employe')->after('phone'); // admin|employe|comptable
            }
            if (!Schema::hasColumn('users','must_change_password')) {
                $table->boolean('must_change_password')->default(false)->after('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users','must_change_password')) $table->dropColumn('must_change_password');
            if (Schema::hasColumn('users','role')) $table->dropColumn('role');
            if (Schema::hasColumn('users','phone')) $table->dropColumn('phone');
        });
    }
};
