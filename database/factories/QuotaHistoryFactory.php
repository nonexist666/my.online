<?php

namespace Database\Factories;

use App\Enums\QuotaEntryType;
use App\Models\QuotaHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuotaHistory>
 */
class QuotaHistoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'actor_id' => null,
            'type' => QuotaEntryType::TopUp,
            'amount' => 1,
            'balance_after' => 1,
            'note' => null,
        ];
    }
}
