<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('DemoAdmin123!'),
            ]
        );

        $admin->role = 'admin';
        $admin->save();

        $user = User::updateOrCreate(
            ['email' => 'user@example.test'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('DemoUser123!'),
            ]
        );

        $user->role = 'user';
        $user->save();
    }
}