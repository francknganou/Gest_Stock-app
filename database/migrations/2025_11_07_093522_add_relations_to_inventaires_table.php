<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationsToInventairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventaires', function (Blueprint $table) {
            //
            // Ajout boutique_id si absent
            if (!Schema::hasColumn('inventaires', 'boutique_id')) {
                $table->unsignedBigInteger('boutique_id')->nullable()->after('user_id');
                $table->foreign('boutique_id')
                    ->references('id')->on('boutiques')
                    ->onDelete('set null');
            }

            // Ajout magasin_id si absent
            if (!Schema::hasColumn('inventaires', 'magasin_id')) {
                $table->unsignedBigInteger('magasin_id')->nullable()->after('boutique_id');
                $table->foreign('magasin_id')
                    ->references('id')->on('magasins')
                    ->onDelete('set null');
            }

            // Ajout date si absent
            if (!Schema::hasColumn('inventaires', 'date')) {
                $table->date('date')->nullable()->after('magasin_id');
            }

            // Ajout commentaire si absent
            if (!Schema::hasColumn('inventaires', 'commentaire')) {
                $table->text('commentaire')->nullable()->after('date');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventaires', function (Blueprint $table) {
            //
            if (Schema::hasColumn('inventaires', 'commentaire')) {
                $table->dropColumn('commentaire');
            }
            if (Schema::hasColumn('inventaires', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('inventaires', 'magasin_id')) {
                $table->dropForeign(['magasin_id']);
                $table->dropColumn('magasin_id');
            }
            if (Schema::hasColumn('inventaires', 'boutique_id')) {
                $table->dropForeign(['boutique_id']);
                $table->dropColumn('boutique_id');
            }
        });
    }
}
