<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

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
            'password' => 'apptest',
            'admin' => true,
        ]);

        $this->call([
            OrganisationSeeder::class,
        ]);
    }
}
