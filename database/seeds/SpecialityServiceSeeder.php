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
                'name' => 'CARDIOLOGÍA',
                'campaign_id' => 1,
                'template_id' => 1
            ],             
            [
                'name' => 'CIRUGIA PEDIATRICA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'CX CABEZA Y CUELLO',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
          
            [
                'name' => 'CX DE COLUMNA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'GINECOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'HEMATOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'ORTOPEDIA Y TRAUMA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'OTORRINOLARINGOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'UROLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [
                'name' => 'CIRUGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
       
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
                'name' => 'CIRUGÍA GENERAL',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ANESTESIOLOGíA',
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
                'name' => 'ORTOPEDIA RODILLA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA PIE',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ORTOPEDIA COLUMNA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'RADIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'OTORRINOLARINGOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CIRUGIA MAXILOFACIAL',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CARDIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'FISIOTERAPIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'DERMATOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'NEUROCIRUGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'CIRUGÍA PLÁSTICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'GINECOLOGÍA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'ENDOCRINOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [
                'name' => 'INFECTOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 1
            ]
                       


        ];

        SpecialityService::insert($specialities);
    }
}
