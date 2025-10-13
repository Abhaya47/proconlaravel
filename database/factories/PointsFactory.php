<?php

namespace Database\Factories;

use App\Models\WholeList;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Points>
 */
class PointsFactory extends Factory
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
            'wholeListId' => WholeList::factory(),
            'description' => $this->faker->text(10),
            'importance' => $this->faker->randomElement([1, 2, 3, 4, 5, 6, 7]),
            'tag' => $this->faker->randomElement([0,1]),
        ];
    }
}
