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
        $email = config('admin.email');
        $password = config('admin.password');

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set ADMIN_PASSWORD in your local .env before seeding.');
        }

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \RuntimeException('Set a valid ADMIN_EMAIL before seeding.');
        }

        User::updateOrCreate([
            'email' => $email,
        ], [
            'name' => 'Amr',
            'password' => $password,
        ]);
    }
}
