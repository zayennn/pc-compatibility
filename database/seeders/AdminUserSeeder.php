<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $username = config('admin.username');
        $email = config('admin.email');
        $password = config('admin.password');

        if (!$name || !$username || !$email || !$password) {
            throw new RuntimeException(
                'Admin credentials must be configured in .env.'
            );
        }

        if (strlen($password) < 8) {
            throw new RuntimeException(
                'Admin password must contain at least 8 characters.'
            );
        }

        $admin = User::firstOrNew([
            'email' => $email,
        ]);

        if (!$admin->exists) {
            $admin->name = $name;
            $admin->username = $username;
            $admin->password = $password;
        } else {
            if (!$admin->username) {
                $admin->username = $username;
            }
        }

        $admin->role = 'admin';

        $admin->save();

        $this->command?->info(
            "Admin account ready: {$email}"
        );
    }
}