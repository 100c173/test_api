<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Amer Oniza',
                'email' => 'amer@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Sara Ahmed',
                'email' => 'sara@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Omar Khaled',
                'email' => 'omar@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Lina Hassan',
                'email' => 'lina@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Ali Tarek',
                'email' => 'ali@example.com',
                'password' => Hash::make('password'),
            ],
        ]);
    }
}
