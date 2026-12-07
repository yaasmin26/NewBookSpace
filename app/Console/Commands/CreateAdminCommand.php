<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookspace:create-admin
                            {--name= : Nama administrator}
                            {--username= : Username administrator (opsional)}
                            {--email= : Email administrator}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat akun administrator BookSpace secara aman melalui CLI tanpa password hardcoded';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama administrator', 'Administrator BookSpace');
        $email = $this->option('email') ?: $this->ask('Email administrator');
        $username = $this->option('username');

        $password = $this->secret('Password administrator (minimal 8 karakter)');
        $passwordConfirmation = $this->secret('Konfirmasi password administrator');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'username' => $username,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100'],
            'username' => ['nullable', 'string', 'min:3', 'max:50', 'regex:/^[a-zA-Z0-9_.-]+$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $normalizedEmail = strtolower(trim((string) $email));

        if (User::where('email', $normalizedEmail)->exists()) {
            $this->error("Akun dengan email {$normalizedEmail} sudah terdaftar.");

            return self::FAILURE;
        }

        $user = new User();
        $user->name = trim((string) $name);
        $user->username = $username ? trim((string) $username) : null;
        $user->email = $normalizedEmail;
        $user->password = Hash::make((string) $password);
        $user->role = User::ROLE_ADMIN;
        $user->email_verified_at = now();
        $user->save();

        $this->info("Akun administrator berhasil dibuat: {$user->email} (role: {$user->role})");

        return self::SUCCESS;
    }
}
