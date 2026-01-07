<?php

namespace Modules\Auth\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\app\Models\User;

class AuthDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::create([
            'full_name' => 'Test User',
            'email' => 'test@example.com',
            'mobile' => '123456789123',
            'password' => Hash::make('password'),
        ]);
    }
}
