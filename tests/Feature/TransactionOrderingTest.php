<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionOrderingTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_transactions_page_show_recent_first_across_deposits_and_transfers()
    {
        $user = User::factory()->create();

        $oldest = $this->deposit($user, 'DEPOSIT-OLDEST', now()->subDays(3));
        $middle = $this->transfer($user, 'TRANSFER-MIDDLE', now()->subDays(2));
        $newest = $this->deposit($user, 'DEPOSIT-NEWEST', now()->subDay());

        $expected = [$newest->hash, $middle->hash, $oldest->hash];

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSeeInOrder($expected);

        $this->actingAs($user)
            ->get('/transactions')
            ->assertOk()
            ->assertSeeInOrder($expected);
    }

    public function test_pending_deposits_table_shows_recent_first()
    {
        $user = User::factory()->create();

        $oldest = $this->deposit($user, 'OLDEST-PENDING', now()->subDays(3));
        $middle = $this->deposit($user, 'MIDDLE-PENDING', now()->subDays(2));
        $newest = $this->deposit($user, 'NEWEST-PENDING', now()->subDay());

        $this->actingAs($user)
            ->get('/deposit')
            ->assertOk()
            ->assertSeeInOrder([$newest->hash, $middle->hash, $oldest->hash]);
    }

    private function deposit(User $user, string $hash, $createdAt): Deposit
    {
        $deposit = Deposit::create([
            'user_id' => $user->id,
            'hash' => $hash,
            'payment_hash' => 'payment-'.$hash,
            'payment_method' => 'bitcoin',
            'amount' => 1000,
            'description' => 'Deposit '.$hash,
            'confirmation_status' => 'pending',
        ]);

        $deposit->forceFill(['created_at' => $createdAt])->save();

        return $deposit;
    }

    private function transfer(User $user, string $hash, $createdAt): Transfer
    {
        $transfer = Transfer::create([
            'user_id' => $user->id,
            'hash' => $hash,
            'transaction_type' => 'Transfer(Debit)',
            'transfer_type' => 'local',
            'account_number' => 1234567890,
            'receipient_name' => 'Recipient',
            'receipient_bank' => 'Bank',
            'amount' => 1000,
            'description' => 'Transfer '.$hash,
            'status' => 'pending',
        ]);

        $transfer->forceFill(['created_at' => $createdAt])->save();

        return $transfer;
    }
}
