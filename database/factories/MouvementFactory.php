<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Article;
use App\Models\Employe;

class MouvementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            //
            'type' => $this->faker->randomElement(['entree', 'sortie']),
            'quantite' => $this->faker->numberBetween(1, 20),
            'date' => $this->faker->date(),
            'article_id' => Article::factory(),
            'employe_id' => Employe::factory(),
        ];
    }
}
