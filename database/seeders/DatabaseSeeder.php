<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Admin', 'email' => 'admin@hopespa.local', 'password' => 'admin123', 'role' => 'admin',
        ]);
    }
}
