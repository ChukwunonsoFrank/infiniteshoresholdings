<?php

namespace App\Services;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransferService
{
    public function create(User $sender, array $attributes): ?Transfer
    {
        return DB::transaction(function () use ($sender, $attributes) {
            $recipientId = User::where('account_number', $attributes['account_number'])->value('id');
            $userIds = array_values(array_unique(array_filter([$sender->id, $recipientId])));
            $users = User::whereIn('id', $userIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $sender = $users->get($sender->id);
            $amount = (int) round($attributes['amount'] * 100);

            if ($amount <= 0 || $sender->balance < $amount) {
                return null;
            }

            $transferGroupId = $recipientId ? Str::ulid() : null;

            $transfer = Transfer::create(array_merge($attributes, [
                'user_id' => $sender->id,
                'hash' => Str::ulid(),
                'transfer_group_id' => $transferGroupId,
                'transaction_type' => 'Transfer',
                'amount' => $amount,
                'status' => 'pending',
            ]));

            $sender->balance -= $amount;
            $sender->total_withdrawn += $amount;
            $sender->save();

            if ($recipientId) {
                $recipient = $users->get($recipientId);
                $recipient->balance += $amount;
                $recipient->total_deposited += $amount;
                $recipient->save();

                Transfer::create(array_merge($attributes, [
                    'user_id' => $recipient->id,
                    'hash' => Str::ulid(),
                    'transfer_group_id' => $transferGroupId,
                    'transaction_type' => 'Transfer(Credit)',
                    'account_number' => $sender->account_number,
                    'amount' => $amount,
                    'status' => 'pending',
                ]));
            }

            return $transfer;
        });
    }
}
