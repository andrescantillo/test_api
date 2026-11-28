<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            [
                'nick' => 'pruebas',
            ],
            [
                'name' => 'Test Api',
                'email' => 'testsolati@mail.com',
                'password' => env('SEED_ADMIN_PASSWORD', 'password'),
                'email_verified_at' => now(),
            ]
        );

        $user->forceFill(['role' => Role::Admin])->save();
    }
}
