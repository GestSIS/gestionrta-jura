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
                'name' => 'Administrateur',
                'lastname' => 'Eca',
                'email' => 'admin@jura.ch',
                'password' => Hash::make('123456'),
                'admin' => true,
                'organisation_id' => null,
            ],
            [
                'name' => 'Commandant',
                'lastname' => 'Sis',
                'email' => 'sis@jura.ch',
                'password' => Hash::make('123456'),
                'admin' => false,
                'organisation_id' => 1,
            ]
        ]);
    }
}
