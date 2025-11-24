<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            //
            'nom' => $this->faker->word(),
            'reference' => strtoupper($this->faker->unique()->bothify('ART###')),
            'stock_initial' => $this->faker->numberBetween(10, 100),
        ];
    }
}
