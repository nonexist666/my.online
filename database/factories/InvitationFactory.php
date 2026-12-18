<?php

namespace Database\Factories;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Invitation>
 */
class InvitationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $groom = fake()->firstNameMale();
        $bride = fake()->firstNameFemale();

        return [
            'user_id' => User::factory(),
            'template_id' => Template::factory(),
            'slug' => Str::slug("{$groom}-{$bride}").'-'.fake()->unique()->numerify('####'),
            'status' => InvitationStatus::Draft,
            'groom_name' => $groom.' '.fake()->lastName(),
            'groom_nickname' => $groom,
            'groom_parents' => 'Bapak '.fake()->lastName().' & Ibu '.fake()->lastName(),
            'bride_name' => $bride.' '.fake()->lastName(),
            'bride_nickname' => $bride,
            'bride_parents' => 'Bapak '.fake()->lastName().' & Ibu '.fake()->lastName(),
            'thumbnail' => null,
            'cover_photo' => null,
            'music_url' => null,
            'og_image' => null,
            'published_at' => null,
            'expires_at' => now()->addMonths(4),
            'manage_token' => Str::random(64),
            'manage_token_expires_at' => null,
            'visitor_count' => 0,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvitationStatus::Active,
            'published_at' => now(),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvitationStatus::Active,
            'published_at' => now()->subMonths(5),
            'expires_at' => now()->subDay(),
        ]);
    }
}
