<?php

namespace Tests\Feature;

use App\Mail\TransferApproved;
use App\Mail\TransferInitiated;
use App\Mail\TransferReceived;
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
    public function test_user_transfers_are_created_pending_and_immediately_change_balances(string $route, array $details)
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
            'receipient_bank' => 'Grandis Offshore Heritage',
            'description' => 'Pending transfer test',
            'otp_token' => '123456',
        ], $details))->assertRedirect($route);

        $transfer = Transfer::where('user_id', $sender->id)->sole();
        $this->assertSame('pending', $transfer->status);
        $this->assertSame(12550, $transfer->amount);
        $this->assertSame(37450, $sender->fresh()->balance);
        $this->assertSame(13550, $sender->fresh()->total_withdrawn);
        $this->assertSame(32550, $recipient->fresh()->balance);
        $this->assertSame(14550, $recipient->fresh()->total_deposited);
        $recipientTransfer = Transfer::where('user_id', $recipient->id)->sole();
        $this->assertSame('Transfer(Credit)', $recipientTransfer->transaction_type);
        $this->assertSame(12550, $recipientTransfer->amount);
        $this->assertSame('pending', $recipientTransfer->status);
        $this->assertSame($transfer->transfer_group_id, $recipientTransfer->transfer_group_id);
        Mail::assertSent(TransferInitiated::class, function (TransferInitiated $mail) use ($sender) {
            $email = view('mail.transfer-initiated', $mail->content()->with)->render();

            return str_contains($email, 'IMF Code')
                && str_contains($email, $sender->swift_code)
                && str_contains($email, 'Tax Code')
                && str_contains($email, $sender->tax_code);
        });
        Mail::assertSent(TransferReceived::class, function (TransferReceived $mail) use ($recipient) {
            $mail->assertTo($recipient->email);

            return true;
        });

        $email = view('mail.transfer-received', [
            'recipient_name' => $recipient->fullname,
            'sender_name' => $sender->fullname,
            'amount' => 125.5,
        ])->render();
        $this->assertStringContainsString($sender->fullname.' just sent you $125.5.', $email);
    }

    public function test_transfer_to_an_unknown_account_immediately_changes_sender_balance_and_total_debit()
    {
        Mail::fake();
        $sender = User::factory()->create();
        $sender->forceFill([
            'balance' => 50000,
            'total_withdrawn' => 1000,
            'otp_token' => '123456',
        ])->save();

        $this->actingAs($sender)->post('/local-transfer', [
            'amount' => '125.50',
            'account_number' => 9876543210,
            'receipient_name' => 'External Recipient',
            'receipient_bank' => 'External Bank',
            'description' => 'External transfer test',
            'otp_token' => '123456',
        ])->assertRedirect('/local-transfer');

        $this->assertSame(37450, $sender->fresh()->balance);
        $this->assertSame(13550, $sender->fresh()->total_withdrawn);
        $this->assertSame(1, Transfer::count());
        Mail::assertNotSent(TransferReceived::class);
    }

    public function test_transfer_is_not_created_when_balance_is_insufficient_at_creation_time()
    {
        Mail::fake();
        $sender = User::factory()->create();
        $sender->forceFill([
            'balance' => 10000,
            'total_withdrawn' => 1000,
            'otp_token' => '123456',
        ])->save();

        $this->actingAs($sender)->from('/local-transfer')->post('/local-transfer', [
            'amount' => '125.50',
            'account_number' => 9876543210,
            'receipient_name' => 'External Recipient',
            'receipient_bank' => 'External Bank',
            'description' => 'Insufficient balance test',
            'otp_token' => '123456',
        ])->assertRedirect('/local-transfer')
            ->assertSessionHas('message', 'Insufficient balance. Please deposit to make a transfer.');

        $this->assertSame(10000, $sender->fresh()->balance);
        $this->assertSame(1000, $sender->fresh()->total_withdrawn);
        $this->assertSame(0, Transfer::count());
    }

    public function test_approving_a_pending_transfer_only_changes_its_status()
    {
        Mail::fake();
        [$admin, $sender, $recipient] = $this->users();
        $transfer = $this->pendingTransfer($sender, $recipient->account_number);

        $this->actingAs($admin)
            ->post('/admin/transfers/approve?id='.$transfer->id)
            ->assertRedirect();

        $this->assertSame('confirmed', $transfer->fresh()->status);
        $this->assertSame(50000, $sender->fresh()->balance);
        $this->assertSame(1000, $sender->fresh()->total_withdrawn);
        $this->assertSame(20000, $recipient->fresh()->balance);
        $this->assertSame(2000, $recipient->fresh()->total_deposited);
        $this->assertDatabaseMissing('transfers', ['transaction_type' => 'Transfer(Credit)']);
        Mail::assertSent(TransferApproved::class, function (TransferApproved $mail) use ($sender) {
            $email = view('mail.transfer-approved', $mail->content()->with)->render();

            return str_contains($email, 'IMF Code')
                && str_contains($email, $sender->swift_code)
                && str_contains($email, 'Tax Code')
                && str_contains($email, $sender->tax_code);
        });

        $this->actingAs($admin)->post('/admin/transfers/approve?id='.$transfer->id);

        $this->assertSame(50000, $sender->fresh()->balance);
        $this->assertSame(20000, $recipient->fresh()->balance);
        Mail::assertSent(TransferApproved::class, 1);
    }

    public function test_approving_an_internal_transfer_confirms_both_records_without_changing_balances_again()
    {
        Mail::fake();
        [$admin, $sender, $recipient] = $this->users();
        $sender->forceFill(['otp_token' => '123456'])->save();

        $this->actingAs($sender)->post('/local-transfer', [
            'amount' => '125.00',
            'account_number' => $recipient->account_number,
            'receipient_name' => $recipient->fullname,
            'receipient_bank' => 'Grandis Offshore Heritage',
            'description' => 'Internal pending transfer',
            'otp_token' => '123456',
        ]);

        $senderTransfer = Transfer::where('user_id', $sender->id)->sole();
        $recipientTransfer = Transfer::where('user_id', $recipient->id)->sole();

        $this->assertSame('pending', $senderTransfer->status);
        $this->assertSame('pending', $recipientTransfer->status);
        $this->assertSame(37500, $sender->fresh()->balance);
        $this->assertSame(32500, $recipient->fresh()->balance);

        $this->actingAs($admin)
            ->post('/admin/transfers/approve?id='.$senderTransfer->id)
            ->assertRedirect();

        $this->assertSame('confirmed', $senderTransfer->fresh()->status);
        $this->assertSame('confirmed', $recipientTransfer->fresh()->status);
        $this->assertSame(37500, $sender->fresh()->balance);
        $this->assertSame(32500, $recipient->fresh()->balance);
        Mail::assertSent(TransferApproved::class, 1);
    }

    public function test_created_transfer_contributes_to_total_debit_on_dashboard()
    {
        Mail::fake();
        [, $sender, $recipient] = $this->users();
        $sender->forceFill(['otp_token' => '123456'])->save();

        $this->actingAs($sender)->post('/local-transfer', [
            'amount' => '125.00',
            'account_number' => $recipient->account_number,
            'receipient_name' => $recipient->fullname,
            'receipient_bank' => 'Grandis Offshore Heritage',
            'description' => 'Dashboard total test',
            'otp_token' => '123456',
        ])->assertRedirect('/local-transfer');

        $this->actingAs($sender)
            ->get('/dashboard')
            ->assertOk()
            ->assertSeeText('Total Debit')
            ->assertSeeText('$135');
    }

    public function test_declining_a_pending_transfer_does_not_reverse_balance_changes()
    {
        Mail::fake();
        [$admin, $sender, $recipient] = $this->users();
        $sender->forceFill(['otp_token' => '123456'])->save();

        $this->actingAs($sender)->post('/local-transfer', [
            'amount' => '125.00',
            'account_number' => $recipient->account_number,
            'receipient_name' => $recipient->fullname,
            'receipient_bank' => 'Grandis Offshore Heritage',
            'description' => 'Declined transfer test',
            'otp_token' => '123456',
        ]);
        $transfer = Transfer::where('user_id', $sender->id)->sole();
        $recipientTransfer = Transfer::where('user_id', $recipient->id)->sole();

        $this->actingAs($admin)
            ->post('/admin/transfers/decline?id='.$transfer->id)
            ->assertRedirect();

        $this->assertSame('declined', $transfer->fresh()->status);
        $this->assertSame('declined', $recipientTransfer->fresh()->status);
        $this->assertSame(37500, $sender->fresh()->balance);
        $this->assertSame(13500, $sender->fresh()->total_withdrawn);
        $this->assertSame(32500, $recipient->fresh()->balance);
        $this->assertSame(14500, $recipient->fresh()->total_deposited);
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
            'receipient_bank' => 'Grandis Offshore Heritage',
            'amount' => 12500,
            'description' => 'Test transfer',
        ]);
    }
}
