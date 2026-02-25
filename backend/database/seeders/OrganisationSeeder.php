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
            ['nom' => 'Test SIS', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'CRISD', 'complement' => '', 'type' => 'Centre de renfort'],
            ['nom' => 'CRISP', 'complement' => '', 'type' => 'Centre de renfort'],
            ['nom' => 'CRISM', 'complement' => '', 'type' => 'Centre de renfort'],
            ['nom' => 'CR Tramelan', 'complement' => '', 'type' => 'Centre de renfort'],
            ['nom' => 'SIS Haute-Sorne', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS 6/12', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Baroche', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Basse-Allaine', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Calabri', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Clos du Doubs', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Courtine', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS FM Centre', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS FM Est', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS FM Ouest', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Haute-Ajoie Centre', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Haute-Ajoie', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Haut-Plateau', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Mont-Terri', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Val-Terbi', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Vendline', 'complement' => '', 'type' => 'SIS'],
            ['nom' => 'SIS Alcosuisse Delémont', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Busch Chevenez', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Caserne Bure', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Flasa Alle', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Hôpital Delémont', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Hôpital Porrentruy', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Louis Lang Porrentruy', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Groupe Corbat Glovelier SA', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Von Roll Choindez', 'complement' => '', 'type' => 'SIS Entreprise'],
            ['nom' => 'SIS Von Roll Delémont', 'complement' => '', 'type' => 'SIS Entreprise'],
        ]);
    }
}
