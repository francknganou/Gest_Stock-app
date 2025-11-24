<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Boutique;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employe>
 */

class EmployeFactory extends Factory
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
            'nom' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'boutique_id' => Boutique::factory(), //crèe automatiquement une boutique une boutique
        ];
    }
}
