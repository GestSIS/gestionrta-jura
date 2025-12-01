<?php

namespace Database\Seeders;

use App\Models\Organisation;
use Illuminate\Database\Seeder;

class OrganisationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organisation::insert([
            ['nom' => 'Test SIS', 'type' => 'SIS'],
            ['nom' => 'CRISD', 'type' => 'Centre de renfort'],
            ['nom' => 'CRISP', 'type' => 'Centre de renfort'],
            ['nom' => 'CRISM', 'type' => 'Centre de renfort'],
            ['nom' => 'CR Tramelan', 'type' => 'Centre de renfort'],
            ['nom' => 'SIS Haute-Sorne', 'type' => 'SIS'],
            ['nom' => 'SIS 6/12', 'type' => 'SIS'],
            ['nom' => 'SIS Baroche', 'type' => 'SIS'],
            ['nom' => 'SIS Basse-Allaine', 'type' => 'SIS'],
            ['nom' => 'SIS Calabri', 'type' => 'SIS'],
            ['nom' => 'SIS Clos du Doubs', 'type' => 'SIS'],
            ['nom' => 'SIS Courtine', 'type' => 'SIS'],
            ['nom' => 'SIS FM Centre', 'type' => 'SIS'],
            ['nom' => 'SIS FM Est', 'type' => 'SIS'],
            ['nom' => 'SIS FM Ouest', 'type' => 'SIS'],
            ['nom' => 'SIS Haute-Ajoie Centre', 'type' => 'SIS'],
            ['nom' => 'SIS Haute-Ajoie', 'type' => 'SIS'],
            ['nom' => 'SIS Haut-Plateau', 'type' => 'SIS'],
            ['nom' => 'SIS Mont-Terri', 'type' => 'SIS'],
            ['nom' => 'SIS Val-Terbi', 'type' => 'SIS'],
            ['nom' => 'SIS Vendline', 'type' => 'SIS'],
            ['nom' => 'SIS Alcosuisse Delémont', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Busch Chevenez', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Caserne Bure', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Flasa Alle', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Hôpital Delémont', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Hôpital Porrentruy', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Louis Lang Porrentruy', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Groupe Corbat Glovelier', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Von Roll Choindez', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Von Roll Delémont', 'type' => 'SIS Entreprise'],
        ]);
    }
}
