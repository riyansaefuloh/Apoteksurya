<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        user::create(['name' => 'owner', 'username' => 'owner', 'email' => 'owner@gmail.com', 'role' => 'owner', 'password' => 'owner.' ]);
        user::create(['name' => 'staff1', 'username' => 'staff1', 'email' => 'staff1@gmail.com', 'role' => 'staff1', 'password' => 'staff1.' ]);
        user::create(['name' => 'staff2', 'username' => 'staff2', 'email' => 'staff2@gmail.com', 'role' => 'staff2', 'password' => 'staff2.' ]);
    }
}
