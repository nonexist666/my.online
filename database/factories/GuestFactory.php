<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Guest>
 */
class GuestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'group_name' => fake()->randomElement(['Keluarga', 'Teman', 'Kantor']),
            'token' => Str::random(40),
            'notes' => null,
            'wa_sent_at' => null,
        ];
    }
}
