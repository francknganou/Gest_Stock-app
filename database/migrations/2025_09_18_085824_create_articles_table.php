<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('reference')->unique();
            $table->integer('stock_initial')->default(0);
            $table->timestamps();
            $table->string('designation')->after('id'); // ajuste la position/nullable si besoin
        });

        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'designation')) {
                $table->string('designation')->nullable()->after('id');
            }
        });

        DB::table('articles')->update([
            'designation' => DB::raw("COALESCE(designation, nom, name, libelle)")
        ]);
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');

        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasColumn('articles', 'designation')) {
                $table->dropColumn('designation');
            }
        });
    }
};
