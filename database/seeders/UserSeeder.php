<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'vtm',
            'email' => 'vtm@gmail.com',
            'password' => Hash::make('vtm'),
            'role' => 'user' // role (admin/user)
        ]);
    }
}

