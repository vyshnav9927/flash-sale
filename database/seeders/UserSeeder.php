<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin / fixed accounts ───────────────────────────────────────────

        $fixed = [
            [
                'name'              => 'Admin User',
                'email'             => 'admin@example.com',
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
            ],
            [
                'name'              => 'John Doe',
                'email'             => 'john@example.com',
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
            ],
            [
                'name'              => 'Jane Smith',
                'email'             => 'jane@example.com',
                'email_verified_at' => null,   // unverified example
                'password'          => Hash::make('password'),
            ],
        ];

        foreach ($fixed as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        // ─── Bulk users via factory (optional) ────────────────────────────────
        // Uncomment the line below if you have a UserFactory and want extra users:
        // User::factory(20)->create();
    }
}
