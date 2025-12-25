<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FirstAdminSeedder extends Seeder
{
    /*
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name' => 'first admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        $admin = Admin::create([
            'user_id' => $user->id,
            'address' => 'new address'
        ]);
    }
}
