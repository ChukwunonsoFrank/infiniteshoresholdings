<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCodesTest extends TestCase
{
    use RefreshDatabase;

    public function test_unique_swift_and_tax_codes_are_generated_for_new_users()
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $this->assertMatchesRegularExpression('/^IMFDUS[A-Z0-9]{6}$/', $firstUser->swift_code);
        $this->assertMatchesRegularExpression('/^[0-9]{10}$/', $firstUser->tax_code);
        $this->assertNotSame($firstUser->swift_code, $secondUser->swift_code);
        $this->assertNotSame($firstUser->tax_code, $secondUser->tax_code);

        $this->assertDatabaseHas('users', [
            'id' => $firstUser->id,
            'swift_code' => $firstUser->swift_code,
            'tax_code' => $firstUser->tax_code,
        ]);
    }
}
