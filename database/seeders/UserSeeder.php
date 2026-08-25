<?php

namespace Database\Seeders;

use App\Models\AccountNumber;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed one normal user and one administrator for local development.
     *
     * @return void
     */
    public function run()
    {
        $this->seedUser([
            'fullname' => 'Test User',
            'country' => 'United States',
            'phone' => '+1 555 010 0001',
            'email' => 'user@example.com',
            'gender' => 'Other',
            'address' => '123 Test Street, Test City, CA 90210',
            'marital_status' => 'Single',
            'account_type' => 'Savings',
            'date_of_birth' => '1990-01-01',
            'account_number' => 1111111111,
            'password' => 'password',
            'unhashed_password' => 'password',
            'email_verified_at' => now(),
        ], false);

        $this->seedUser([
            'fullname' => 'Test Administrator',
            'country' => 'United States',
            'phone' => '+1 555 010 0002',
            'email' => 'admin@example.com',
            'gender' => 'Other',
            'address' => '456 Admin Avenue, Test City, CA 90210',
            'marital_status' => 'Single',
            'account_type' => 'Checking',
            'date_of_birth' => '1990-01-01',
            'account_number' => 1111111112,
            'password' => 'password',
            'unhashed_password' => 'password',
            'email_verified_at' => now(),
        ], true);
    }

    private function seedUser(array $attributes, bool $isAdmin): void
    {
        $user = User::updateOrCreate(
            ['email' => $attributes['email']],
            $attributes,
        );

        $user->forceFill(['is_admin' => $isAdmin])->save();

        AccountNumber::updateOrCreate(
            ['user_id' => $user->id],
            ['account_number' => $user->account_number],
        );
    }
}
