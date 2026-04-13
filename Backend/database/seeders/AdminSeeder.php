<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'kingalameen@admin.local'],
            [
                'name' => 'King Alameen',
                'email' => 'kingalameen@admin.local',
                'password' => Hash::make('king'),
                'is_admin' => true,
                'account_type' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        echo "✅ Admin user created successfully!\n";
        echo "Email: kingalameen@admin.local\n";
        echo "Password: king\n";
    }
}
