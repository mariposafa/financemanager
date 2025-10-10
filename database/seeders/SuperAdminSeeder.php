<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'nicholas.joe.sumantri@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);
    }
}

// Run with: php artisan make:seeder SuperAdminSeeder
// Then add to DatabaseSeeder.php: $this->call(SuperAdminSeeder::class);
// Run: php artisan db:seed --class=SuperAdminSeeder