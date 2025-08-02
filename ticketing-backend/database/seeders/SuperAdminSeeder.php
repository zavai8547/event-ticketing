<?php
// database/seeders/SuperAdminSeeder.php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $superAdmins = [
            ['name' => 'Rodney Zavai', 'email' => 'zavairodney@gmail.com'],
            ['name' => 'Admin Two', 'email' => 'admin2@example.com'],
            ['name' => 'Admin Three,, Sydelle Zavai', 'email' => 'rodneyzavai@gmail.com'],
        ];

        foreach ($superAdmins as $admin) {
            User::create([
                'name' => $admin['name'],
                'email' => $admin['email'],
                'password' => Hash::make('password'), // change later
                'role' => 'super_admin',
            ]);
        }
    }
}
