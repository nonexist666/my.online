<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rsvp>
 */
class RsvpFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'invitation_id' => Invitation::factory(),
            'guest_id' => null,
            'name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'attendance' => AttendanceStatus::Attending,
            'guest_count' => 1,
            'ip' => fake()->ipv4(),
        ];
    }
}
