<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ],
        [
            'name' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin'
        ]);

        User::firstOrCreate([
            'email' => 'teacher@gmail.com',
        ],    
        [
            'name' => 'John',
            'password' => Hash::make('teacher'),
            'role' => 'teacher'
        ]);

        User::firstOrCreate([
            'email' => 'student@gmail.com',
        ],
        [
            'name' => 'Jane',
           
            'password' => Hash::make('student'),
            'role' => 'student'
        ]);
    }
}
