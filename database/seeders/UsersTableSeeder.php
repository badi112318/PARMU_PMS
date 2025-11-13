<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Only create Super Admin if table is empty
        if (User::count() === 0) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'pnp12345@gmail.com',
                'password' => 'password123', // Mutator will hash this
                'role' => 'Super Admin',
                'gender' => 'Female',
                'dob' => '1990-01-01',
                'profile_picture' => null, // no picture by default
            ]);
        }
    }
}
