<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Club;
use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $organizer = User::factory()->create([
            'name' => 'Olivia Organizer',
            'email' => 'organizer@example.com',
        ]);

        User::factory()->create([
            'name' => 'Alice Attendee',
            'email' => 'alice@example.com',
        ]);

        $clubs = collect([
            Club::create(['name' => 'Robotics Club', 'slug' => 'robotics-club', 'description' => 'Build and program robots.']),
            Club::create(['name' => 'Music Club', 'slug' => 'music-club', 'description' => 'Jam sessions, concerts and open mics.']),
            Club::create(['name' => 'Debate Society', 'slug' => 'debate-society', 'description' => 'Weekly debates on current topics.']),
        ]);

        // 20 events by our organizer. The fn () runs once per event, so each one gets a random club.
        Event::factory()->count(20)->create([
            'user_id' => $organizer->id,
            'club_id' => fn () => $clubs->random()->id,
        ]);
    }
}