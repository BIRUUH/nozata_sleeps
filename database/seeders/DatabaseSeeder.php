<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@nozata.local')],
            [
                'name' => 'Nozata Admin',
                'username' => env('ADMIN_USERNAME', 'admin'),
                'password' => env('ADMIN_PASSWORD', 'admin12345'),
                'role' => 'admin',
                'is_active' => true,
                'daily_sleep_target_minutes' => 480,
                'notification_enabled' => true,
                'theme_preference' => 'dark',
            ]
        );
    }
}
