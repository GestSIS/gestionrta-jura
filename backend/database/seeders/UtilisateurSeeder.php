<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Administrator',
                'email' => 'test@gmail.com',
                'password' => Hash::make('apptest'),
                'admin' => true,
                'organisation_id' => null,
            ],
            [
                'name' => 'User',
                'email' => 'yep@gmail.com',
                'password' => Hash::make('apptest'),
                'admin' => false,
                'organisation_id' => 1,
            ]
        ]);
    }
}
