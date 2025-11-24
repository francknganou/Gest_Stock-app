<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLuAtToMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up():void
    {
        Schema::table('messages', function (Blueprint $table) {
            //
            // timestamp pour la date/heure de lecture
            $table->timestamp('lu_at')->nullable();
            // adapte "corps" si le nom de ta colonne contenu est différent
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down():void
    {
        Schema::table('messages', function (Blueprint $table) {
            //
            $table->dropColumn('lu_at');
        });
    }
}
