<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Club;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relationships\BelongsTo;
/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    
    public function definition(): array
    {
        return [
             // If no club or user is given, the factory creates one.
            'club_id' => Club::factory(),
            'user_id' => User::factory(),
            'title' => rtrim(fake()->sentence(4), '.'),
            'description' => fake()->paragraph(),
            'venue' => fake()->randomElement(['Main Auditorium', 'Room 101', 'Lab 2', 'Library Hall', 'Sports Ground']),
            // A random day, then a sensible time: between 9:00 and 18:30, on the hour or half hour.
            'starts_at' => fake()->dateTimeBetween('+1 week', '+3 months')
                ->setTime(fake()->numberBetween(9, 18), fake()->randomElement([0, 30])),
            // About 1 in 4 events has no limit (null).
            'capacity' => fake()->optional(0.75)->numberBetween(10, 100),

        ];
    }
}
