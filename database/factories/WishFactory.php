<?php

namespace Database\Factories;

use App\Enums\WishStatus;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wish>
 */
class WishFactory extends Factory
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
            'message' => fake()->sentence(),
            'status' => WishStatus::Visible,
            'ip' => fake()->ipv4(),
        ];
    }
}
