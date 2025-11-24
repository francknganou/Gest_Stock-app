<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToInventairesTable extends Migration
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
            // identification
        $table->unsignedBigInteger('article_id')->nullable()->after('magasin_id');
        $table->string('reference_code')->nullable()->after('article_id');

        // Quantité
        $table->integer('quantite_stock')->default(0);
        $table->integer('quantite_commandee')->default(0);

        // Valeur
        $table->decimal('prix_unitaire', 12, 2)->nullable();
        $table->decimal('valeur_totale', 14, 2)->nullable();

        // Catégorie / emplacement
        $table->unsignedBigInteger('categorie_id')->nullable();
        $table->string('emplacement')->nullable();

        // État
        $table->string('etat')->default('neuf'); // neuf / usage / endommage

        // Historique
        $table->date('date_acquisition')->nullable();

        // Propriétaire
        $table->string('proprietaire')->nullable();

        // relations (optionnel si tu veux les contraintes)
        // $table->foreign('article_id')->references('id')->on('articles')->onDelete('set null');
        // $table->foreign('categorie_id')->references('id')->on('categories')->onDelete('set null');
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
            $table->dropColumn([
                'article_id','reference_code',
                'quantite_stock','quantite_commandee',
                'prix_unitaire','valeur_totale',
                'categorie_id','emplacement',
                'etat','date_acquisition','proprietaire',
            ]);
        });
    }
}
