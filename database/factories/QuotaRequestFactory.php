<?php

namespace Database\Factories;

use App\Enums\QuotaRequestStatus;
use App\Models\QuotaRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuotaRequest>
 */
class QuotaRequestFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'quantity' => 1,
            'note' => null,
            'status' => QuotaRequestStatus::Pending,
            'handled_by' => null,
            'handled_at' => null,
        ];
    }
}
