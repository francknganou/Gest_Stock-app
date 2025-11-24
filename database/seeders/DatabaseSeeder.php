<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Boutique;
use App\Models\Employe; //  Import du modèle Employe
use App\Models\Article;
use App\Models\Mouvement;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $boutiques = Boutique::factory(3)->create([
            'user_id' => $admin->id,
        ]);

        foreach ($boutiques as $boutique) {
            $employes = Employe::factory(2)->create([
                'boutique_id' => $boutique->id,
            ]);

            $articles = Article::factory(5)->create();

            foreach ($employes as $employe) {
                foreach ($articles as $article) {
                    Mouvement::factory(3)->create([
                        'article_id' => $article->id,
                        'employe_id' => $employe->id,
                    ]);
                }
            }
        }

    }
}
