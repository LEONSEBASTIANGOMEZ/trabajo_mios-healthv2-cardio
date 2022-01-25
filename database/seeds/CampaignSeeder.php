<?php

use Illuminate\Database\Seeder;
use App\Models\Campaign;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $campaigns =  [
            [
                'name' => 'Clínica Country',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ],
            [
                'name' => 'Clínica Colina',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ]
            /*,
            [
                'name' => 'Clínica Country - Oncología',
            ],
            [
                'name' => 'Clínica Country Radiología',
                'template_id' => 3,
            ],
            [
                'name' => 'Clínica Country Materno Fetal',
                'template_id' => 4,
            ],
            [
                'name' => 'Clínica la Colina',
                'template_id' => 5,
            ],      
            [
                'name' => 'Soat y Clínica de Heridas',
                'template_id' => 6,
            ],
            [
                'name' => 'Clínica Country PET',
                'template_id' => 7,
            ],   
            [
                'name' => 'Clínica Country Neumología',
                'template_id' => 8,
            ],                     
            [
                'name' => 'Clínica Country Anestesiología',
                'template_id' => 9,
            ],
            [
                'name' => 'Clínica Country Gastroenterología',
                'template_id' => 10,
            ],
            [
                'name' => 'Consultorios Médicos Office P',
                'template_id' => 11,
            ],
            [
                'name' => 'Procedimientos de menores',
                'template_id' => 12,
            ],            
            [
                'name' => 'Materno Fetal Office Park',
                'template_id' => 13,
            ],
            [
                'name' => 'Oncología Office Park',
                'template_id' => 14,
            ],   */                        
          ];

          Campaign::insert($campaigns);

    }
}
