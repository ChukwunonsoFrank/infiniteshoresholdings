<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminUserCodesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_disable_and_enable_a_users_imf_and_tax_codes()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $swiftCode = $user->swift_code;
        $taxCode = $user->tax_code;

        $this->actingAs($admin)
            ->get('/admin/users/togglecodes?id='.$user->id)
            ->assertOk()
            ->assertSeeText('Enable IMF/Tax Code');

        $this->assertTrue((bool) $user->fresh()->imf_tax_codes_disabled);
        $this->assertSame($swiftCode, $user->fresh()->swift_code);
        $this->assertSame($taxCode, $user->fresh()->tax_code);

        $this->get('/admin/users/togglecodes?id='.$user->id)
            ->assertOk()
            ->assertSeeText('Disable IMF/Tax Code');

        $this->assertFalse((bool) $user->fresh()->imf_tax_codes_disabled);
    }

    /**
     * @dataProvider transferOtpRoutes
     */
    public function test_user_with_disabled_codes_cannot_request_a_transfer_otp(string $route)
    {
        Mail::fake();
        $user = User::factory()->create([
            'balance' => 50000,
            'imf_tax_codes_disabled' => true,
        ]);

        $response = $this->actingAs($user)
            ->from(str_replace('/otp', '', $route))
            ->post($route, ['amount' => '100.00']);

        $response->assertRedirect(str_replace('/otp', '', $route));
        $response->assertSessionHas('message', 'You do not have an IMF and Tax Code for this transaction. Kindly reach out to support via chat or by email at support@grandisoffshoreheritage.com');
        Mail::assertNothingSent();
    }

    public function transferOtpRoutes(): array
    {
        return [
            'local' => ['/local-transfer/otp'],
            'domestic' => ['/domestic-transfer/otp'],
            'international' => ['/international-transfer/otp'],
        ];
    }
}
