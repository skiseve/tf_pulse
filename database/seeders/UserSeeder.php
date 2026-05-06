<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // The Main Admin
        User::create([
            'name' => 'ICT Manager',
            'email' => 'admin@tasky.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'staff_code' => 'ICT-MGR',
            'team' => 'Management',
            'section' => 'ICT Governance',
        ]);

        // A Sample User from your sheet
        User::create([
            'name' => 'Systems Officer',
            'email' => 'user@tasky.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'staff_code' => 'ICTO[E]',
            'team' => 'Systems Team',
            'section' => 'System Administration',
        ]);
    }
}
