<?php

namespace Database\Factories;

use App\Models\Points;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WholeList>
 */
class WholeListFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'uid' => User::factory(),
            'name' => $this->faker->text(10),
            'description' => $this->faker->text(20),
        ];
    }
}

