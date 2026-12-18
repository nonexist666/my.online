<?php

namespace App\Services;

use App\Enums\QuotaEntryType;
use App\Exceptions\QuotaException;
use App\Models\QuotaHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class QuotaService
{
    public function topUp(User $user, int $amount, User $actor, ?string $note = null): QuotaHistory
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Jumlah top-up minimal 1.');
        }

        return DB::transaction(function () use ($user, $amount, $actor, $note): QuotaHistory {
            $locked = $this->lock($user);
            $locked->quota += $amount;
            $locked->save();

            return $this->record($locked, QuotaEntryType::TopUp, $amount, $actor, $note);
        });
    }

    public function adjust(User $user, int $targetBalance, User $actor, ?string $note = null): QuotaHistory
    {
        if ($targetBalance < 0) {
            throw new InvalidArgumentException('Kuota tidak boleh negatif.');
        }

        return DB::transaction(function () use ($user, $targetBalance, $actor, $note): QuotaHistory {
            $locked = $this->lock($user);
            $delta = $targetBalance - $locked->quota;

            if ($delta === 0) {
                throw QuotaException::noChange($locked->quota);
            }

            $locked->quota = $targetBalance;
            $locked->save();

            return $this->record($locked, QuotaEntryType::Adjust, $delta, $actor, $note);
        });
    }

    public function deduct(User $user, int $amount, User $actor, ?string $note = null): QuotaHistory
    {
        if ($amount < 1) {
            throw new InvalidArgumentException('Jumlah pemakaian minimal 1.');
        }

        return DB::transaction(function () use ($user, $amount, $actor, $note): QuotaHistory {
            $locked = $this->lock($user);

            if ($locked->quota < $amount) {
                throw QuotaException::insufficient();
            }

            $locked->quota -= $amount;
            $locked->save();

            return $this->record($locked, QuotaEntryType::Deduct, -$amount, $actor, $note);
        });
    }

    private function lock(User $user): User
    {
        /** @var User $locked */
        $locked = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

        return $locked;
    }

    private function record(User $locked, QuotaEntryType $type, int $amount, User $actor, ?string $note): QuotaHistory
    {
        /** @var QuotaHistory $history */
        $history = $locked->quotaHistories()->create([
            'actor_id' => $actor->id,
            'type' => $type->value,
            'amount' => $amount,
            'balance_after' => $locked->quota,
            'note' => $note,
        ]);

        return $history;
    }
}
