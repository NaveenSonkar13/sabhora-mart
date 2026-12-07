<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$name || !$email || !$password) {
            throw new RuntimeException(
                'Please set ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD in your .env file.'
            );
        }

        $admin = User::firstOrNew(['email' => $email]);

        $admin->name = $name;
        $admin->password = $password;
        $admin->role = 'admin';

        $admin->save();
    }
}