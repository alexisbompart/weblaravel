<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $admin = User::create([
            'email' => 'admin@example.com',
            'name' => 'Admin',
            'password' => Hash::make('admin123'),
        ]);

        $admin->assignRole('admin');


    }
}
