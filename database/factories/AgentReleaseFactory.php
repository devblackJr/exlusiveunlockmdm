<?php

namespace Database\Factories;

use App\Models\AgentRelease;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AgentRelease>
 */
class AgentReleaseFactory extends Factory
{
    protected $model = AgentRelease::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
        ];
    }
}
