<?php

namespace Database\Factories;

use App\Models\club;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Databse\Eloquent\Relationships\HasMany;

/**
 * @extends Factory<club>
 */
class ClubFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' Club';
        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(12),
            'capacity' => fake()->numberBetween(5, 15),
        ];
    }
}
