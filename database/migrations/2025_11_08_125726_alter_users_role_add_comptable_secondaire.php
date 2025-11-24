<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUsersRoleAddComptableSecondaire extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('admin','comptable','comptable_secondaire','employe') DEFAULT 'employe'
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM('admin','comptable','employe') DEFAULT 'employe'
        ");
    }
}
