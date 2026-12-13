<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@admin.es'],
            [
                'name' => 'Admin Surco',
                'password' => 'admin',
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@novastore.test'],
            [
                'name' => 'Jamie Customer',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ],
        );
    }
}
