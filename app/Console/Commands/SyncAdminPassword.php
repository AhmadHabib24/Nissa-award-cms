<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SyncAdminPassword extends Command
{
    protected $signature = 'admin:sync-password';

    protected $description = 'Create or update the Filament admin user using ADMIN_EMAIL and ADMIN_PASSWORD from .env';

    public function handle(): int
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $password || strlen($password) < 12) {
            $this->error('Set ADMIN_PASSWORD in .env (at least 12 characters), then run: php artisan config:clear');

            return self::FAILURE;
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => config('admin.name')]
        );

        $user->password = $password;
        $user->save();

        $this->info("Admin password updated for {$email}.");

        return self::SUCCESS;
    }
}