<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::insert([
            'name' => 'Administrator',
            'email' => 'test@gmail.com',
            'password' => Hash::make('apptest'),
            'admin' => true,
            'organisation_id' => null,
        ]);

        User::insert([
            'name' => 'User',
            'email' => 'yep@gmail.com',
            'password' => Hash::make('apptest'),
            'admin' => false,
            'organisation_id' => 1,
        ]);

        $this->call([
            OrganisationSeeder::class,
        ]);
    }
}
