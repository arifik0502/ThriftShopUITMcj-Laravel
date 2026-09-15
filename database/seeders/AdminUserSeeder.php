<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds one working admin account. Original app shipped a seeded admin
 * row whose password column held a bcrypt hash that admin-login.php could
 * never actually match (see AdminAuthController's docblock) — this seeder
 * creates an admin with a real, known password via Hash::make(), so
 * `php artisan db:seed` produces an admin you can actually log in with.
 *
 * CHANGE THIS PASSWORD before deploying anywhere real.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@admin.thrift.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
                'email_verified' => true,
            ]
        );
    }
}
