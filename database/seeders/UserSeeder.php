<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::factory(2)->create();
        
        // Data Admin
        User::create([
            "name" => "Hani ADM",
            "email" => "admin1@gmail.com",
            "password" => Hash::make("admin123")
        ]);

        User::create([
            "name" => "Galaksi ADM",
            "email" => "admin2@gmail.com",
            "password" => Hash::make("admin456")
        ]);

        User::create([
            "name" => "Laras ADM",
            "email" => "admin3@gmail.com",
            "password" => Hash::make("admin789")
        ]);
    }
}
