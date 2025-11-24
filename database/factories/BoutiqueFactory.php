<?php

namespace Database\Factories;
use App\Models\User; 
use Illuminate\Database\Eloquent\Factories\Factory;

class BoutiqueFactory extends Factory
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
            'nom' => $this->faker->company(),
            'localisation' => $this->faker->city(),
            'user_id' => User::factory(), // admin
        ];
    }
}
