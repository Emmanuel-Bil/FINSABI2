<?php

use App\Models\Pays;
use Illuminate\Database\Seeder;
class PaysSeeder extends Seeder
{
    public function run()
    {
        $pays = [
            ['nom' => 'Bénin', 'code' => 'BJ', 'indicatif' => '+229'],
            ['nom' => 'Burkina Faso', 'code' => 'BF', 'indicatif' => '+226'],
            ['nom' => 'Cap-Vert', 'code' => 'CV', 'indicatif' => '+238'],
            ['nom' => 'Côte d\'Ivoire', 'code' => 'CI', 'indicatif' => '+225'],
            ['nom' => 'Gambie', 'code' => 'GM', 'indicatif' => '+220'],
            ['nom' => 'Ghana', 'code' => 'GH', 'indicatif' => '+233'],
            ['nom' => 'Guinée', 'code' => 'GN', 'indicatif' => '+224'],
            ['nom' => 'Guinée-Bissau', 'code' => 'GW', 'indicatif' => '+245'],
            ['nom' => 'Libéria', 'code' => 'LR', 'indicatif' => '+231'],
            ['nom' => 'Mali', 'code' => 'ML', 'indicatif' => '+223'],
            ['nom' => 'Mauritanie', 'code' => 'MR', 'indicatif' => '+222'],
            ['nom' => 'Niger', 'code' => 'NE', 'indicatif' => '+227'],
            ['nom' => 'Nigéria', 'code' => 'NG', 'indicatif' => '+234'],
            ['nom' => 'Sénégal', 'code' => 'SN', 'indicatif' => '+221'],
            ['nom' => 'Sierra Leone', 'code' => 'SL', 'indicatif' => '+232'],
            ['nom' => 'Togo', 'code' => 'TG', 'indicatif' => '+228'],
        ];

        foreach ($pays as $p) {
            Pays::create($p);
        }
    }
}
