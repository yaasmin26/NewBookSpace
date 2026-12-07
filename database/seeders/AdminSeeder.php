<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Create or update the initial administrator account from environment config.
     */
    public function run(): void
    {
        $email = config('bookspace.admin.email');
        $password = config('bookspace.admin.password');
        $name = config('bookspace.admin.name', 'Administrator BookSpace');
        $username = config('bookspace.admin.username', 'admin');

        if (empty($email) || empty($password)) {
            $this->command?->warn(
                'AdminSeeder dilewati: set ADMIN_EMAIL dan ADMIN_PASSWORD di .env, atau gunakan perintah "php artisan bookspace:create-admin".'
            );

            return;
        }

        if (strlen((string) $password) < 8) {
            $this->command?->error('ADMIN_PASSWORD minimal harus 8 karakter.');

            return;
        }

        $user = User::firstOrNew(['email' => strtolower(trim((string) $email))]);
        $user->name = trim((string) $name);
        $user->username = $username ? trim((string) $username) : null;
        $user->password = Hash::make((string) $password);
        $user->role = User::ROLE_ADMIN;
        $user->email_verified_at ??= now();
        $user->save();

        $this->command?->info("Akun admin berhasil disiapkan untuk {$user->email}.");
    }
}
