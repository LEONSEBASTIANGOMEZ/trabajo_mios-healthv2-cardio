<?php

use App\Models\SpecialityService;
use Illuminate\Database\Seeder;

class SpecialityServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $specialities=[
            [
                'name' => 'COUNTRY ANESTESIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'COUNTRY CARDIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'COUNTRY GASTROENTEROLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'COUNTRY MATERNOFETAL',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'COUNTRY ONCOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'COUNTRY RADIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'MATERNO FETAL OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'ONCOLOGIA OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [
                'name' => 'SOAT CLINICA HERIDAS',
                'campaign_id' => 1,
                'template_id' => 1
            ],

            [
                'name' => 'ANESTESIOLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CIRUGIA MAXILOFACIAL',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CIRUGIA PLASTICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ENDOCRINOLOGIA PEDIATRICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'INFECTOLOGIA PEDIATRICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'NEUROCIRUGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA COLUMNA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA PIE',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA TRAUMA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA TRAUMA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'OTORRINOLARINGOLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CARDIOLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CIRUGIA GENERAL',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'DERMATOLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'FISIOTERAPIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ASTROENTEROLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'GINECOLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA RODILLA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'RADIOLOGIA',
                'campaign_id' => 2,
                'template_id' => 1
            ]

        ];

        SpecialityService::insert($specialities);
    }
}
