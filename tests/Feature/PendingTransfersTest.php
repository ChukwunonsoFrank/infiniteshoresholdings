<?php

namespace Tests\Feature;

use App\Mail\TransferApproved;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PendingTransfersTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @dataProvider transferRoutes
     */
    public function test_user_transfers_are_created_pending_without_changing_balances(string $route, array $details)
    {
        Mail::fake();
        $sender = User::factory()->create();
        $sender->forceFill([
            'balance' => 50000,
            'total_withdrawn' => 1000,
            'otp_token' => '123456',
        ])->save();
        $recipient = User::factory()->create();
        $recipient->forceFill([
            'account_number' => 9876543210,
            'balance' => 20000,
            'total_deposited' => 2000,
        ])->save();

        $this->actingAs($sender)->post($route, array_merge([
            'amount' => '125.50',
            'account_number' => $recipient->account_number,
            'receipient_name' => $recipient->fullname,
            'receipient_bank' => 'Infinite Shores',
            'description' => 'Pending transfer test',
            'otp_token' => '123456',
        ], $details))->assertRedirect($route);

        $transfer = Transfer::where('user_id', $sender->id)->sole();
        $this->assertSame('pending', $transfer->status);
        $this->assertSame(12550, $transfer->amount);
        $this->assertSame(50000, $sender->fresh()->balance);
        $this->assertSame(1000, $sender->fresh()->total_withdrawn);
        $this->assertSame(20000, $recipient->fresh()->balance);
        $this->assertSame(2000, $recipient->fresh()->total_deposited);
    }

    public function test_approving_a_pending_transfer_debits_sender_and_credits_matching_recipient_once()
    {
        Mail::fake();
        [$admin, $sender, $recipient] = $this->users();
        $transfer = $this->pendingTransfer($sender, $recipient->account_number);

        $this->actingAs($admin)
            ->post('/admin/transfers/approve?id='.$transfer->id)
            ->assertRedirect();

        $this->assertSame('confirmed', $transfer->fresh()->status);
        $this->assertSame(37500, $sender->fresh()->balance);
        $this->assertSame(13500, $sender->fresh()->total_withdrawn);
        $this->assertSame(32500, $recipient->fresh()->balance);
        $this->assertSame(14500, $recipient->fresh()->total_deposited);
        $this->assertDatabaseHas('transfers', [
            'user_id' => $recipient->id,
            'transaction_type' => 'Transfer(Credit)',
            'amount' => 12500,
            'status' => 'confirmed',
        ]);
        Mail::assertSent(TransferApproved::class, 1);

        $this->actingAs($admin)->post('/admin/transfers/approve?id='.$transfer->id);

        $this->assertSame(37500, $sender->fresh()->balance);
        $this->assertSame(32500, $recipient->fresh()->balance);
        $this->assertSame(1, Transfer::where('transaction_type', 'Transfer(Credit)')->count());
    }

    public function test_approved_transfer_contributes_to_total_debit_on_dashboard()
    {
        Mail::fake();
        [$admin, $sender, $recipient] = $this->users();
        $transfer = $this->pendingTransfer($sender, $recipient->account_number);

        $this->actingAs($admin)
            ->post('/admin/transfers/approve?id='.$transfer->id)
            ->assertRedirect();

        $this->actingAs($sender)
            ->get('/dashboard')
            ->assertOk()
            ->assertSeeText('Total Debit')
            ->assertSeeText('$135');
    }

    public function test_declining_a_pending_transfer_does_not_change_balances()
    {
        [$admin, $sender, $recipient] = $this->users();
        $transfer = $this->pendingTransfer($sender, $recipient->account_number);

        $this->actingAs($admin)
            ->post('/admin/transfers/decline?id='.$transfer->id)
            ->assertRedirect();

        $this->assertSame('declined', $transfer->fresh()->status);
        $this->assertSame(50000, $sender->fresh()->balance);
        $this->assertSame(20000, $recipient->fresh()->balance);
        $this->assertDatabaseMissing('transfers', ['transaction_type' => 'Transfer(Credit)']);
    }

    public function transferRoutes(): array
    {
        return [
            'local' => ['/local-transfer', []],
            'domestic' => ['/domestic-transfer', ['routing_number' => '021000021']],
            'international' => ['/international-transfer', [
                'swift_code' => 'ISHHUS33',
                'account_type' => 'Savings',
                'bank_country' => 'United States',
            ]],
        ];
    }

    private function users(): array
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $sender = User::factory()->create();
        $sender->forceFill([
            'balance' => 50000,
            'total_withdrawn' => 1000,
        ])->save();
        $recipient = User::factory()->create();
        $recipient->forceFill([
            'account_number' => 9876543210,
            'balance' => 20000,
            'total_deposited' => 2000,
        ])->save();

        return [$admin, $sender, $recipient];
    }

    private function pendingTransfer(User $sender, int $accountNumber): Transfer
    {
        return Transfer::create([
            'user_id' => $sender->id,
            'hash' => 'pending-transfer',
            'transaction_type' => 'Transfer',
            'transfer_type' => 'Local',
            'account_number' => $accountNumber,
            'receipient_name' => 'Recipient User',
            'receipient_bank' => 'Infinite Shores',
            'amount' => 12500,
            'description' => 'Test transfer',
        ]);
    }
}
