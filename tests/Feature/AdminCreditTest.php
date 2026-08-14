<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCreditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_credit_creates_a_deposit_visible_on_the_users_dashboard()
    {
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
        $this->assertSame('confirmed', $deposit->confirmation_status);
        $this->assertSame(22550, $user->fresh()->balance);
        $this->assertSame(15050, $user->fresh()->total_deposited);
        $this->assertDatabaseMissing('deposits', ['user_id' => $admin->id]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee((string) $deposit->hash)
            ->assertSee('Admin account credit');
    }
}
