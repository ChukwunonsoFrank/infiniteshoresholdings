<?php

namespace Tests\Feature;

use App\Mail\DepositCredited;
use App\Models\Deposit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminCreditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_credit_creates_a_deposit_visible_on_the_users_dashboard()
    {
        Mail::fake();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 10000,
            'total_deposited' => 2500,
        ])->save();

        $this->actingAs($admin)
            ->post('/admin/users/debit-or-credit', [
                'user_id' => $user->id,
                'transaction_type' => 'credit',
                'amount' => '125.50',
                'description' => 'Admin account credit',
            ])
            ->assertOk();

        $deposit = Deposit::where('user_id', $user->id)->sole();

        $this->assertSame(12550, $deposit->amount);
        $this->assertSame('pending', $deposit->confirmation_status);
        $this->assertNotNull($deposit->credited_at);
        $this->assertSame(22550, $user->fresh()->balance);
        $this->assertSame(15050, $user->fresh()->total_deposited);
        $this->assertDatabaseMissing('deposits', ['user_id' => $admin->id]);

        Mail::assertSent(DepositCredited::class, function (DepositCredited $mail) use ($user) {
            $mail->assertTo($user->email);

            return true;
        });

        $email = view('mail.deposit-credited', [
            'fullname' => $user->fullname,
            'amount' => 125.5,
            'confirmation_status' => 'pending',
        ])->render();

        $this->assertStringContainsString('Your account has been credited with $125.5.', $email);
        $this->assertStringNotContainsString('Payment Gateway', $email);
        $this->assertStringNotContainsString('Reference', $email);
        $this->assertStringNotContainsString('Hash', $email);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee((string) $deposit->hash)
            ->assertSee('Admin account credit');
    }

    public function test_confirming_an_admin_credit_does_not_credit_the_balance_again()
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 10000,
            'total_deposited' => 2500,
        ])->save();

        $this->actingAs($admin)->post('/admin/users/debit-or-credit', [
            'user_id' => $user->id,
            'transaction_type' => 'credit',
            'amount' => '125.50',
            'description' => 'Admin account credit',
        ]);

        $deposit = Deposit::where('user_id', $user->id)->sole();

        $this->actingAs($admin)
            ->get('/admin/deposits/approve?id='.$deposit->id)
            ->assertRedirect();

        $this->assertSame('confirmed', $deposit->fresh()->confirmation_status);
        $this->assertSame(22550, $user->fresh()->balance);
        $this->assertSame(15050, $user->fresh()->total_deposited);
    }

    public function test_confirming_an_uncredited_deposit_credits_the_balance()
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 10000,
            'total_deposited' => 2500,
        ])->save();

        $deposit = Deposit::create([
            'user_id' => $user->id,
            'hash' => 'deposit-id',
            'payment_hash' => 'payment-id',
            'payment_method' => 'Bitcoin',
            'amount' => 12550,
            'description' => 'User deposit',
            'confirmation_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/admin/deposits/approve?id='.$deposit->id)
            ->assertRedirect();

        $this->assertSame('confirmed', $deposit->fresh()->confirmation_status);
        $this->assertNotNull($deposit->fresh()->credited_at);
        $this->assertSame(22550, $user->fresh()->balance);
        $this->assertSame(15050, $user->fresh()->total_deposited);
    }
}
