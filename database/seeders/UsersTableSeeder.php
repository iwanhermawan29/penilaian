<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $hrd = Role::where('name', 'HRD')->first();
        $dir = Role::where('name', 'Direktur')->first();

        User::firstOrCreate(
            ['email' => 'hrd@example.com'],
            [
                'name'     => 'User HRD',
                'password' => Hash::make('password'),
                'role_id'  => $hrd->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'direktur@example.com'],
            [
                'name'     => 'User Direktur',
                'password' => Hash::make('password'),
                'role_id'  => $dir->id,
            ]
        );
    }
}
