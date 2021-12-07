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
            [ //1
                'name' => 'CARDIOLOGÍA',
                'campaign_id' => 1,
                'template_id' => 1
            ],             
            [ //2
                'name' => 'CIRUGIA PEDIATRICA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [ //3
                'name' => 'CX CABEZA Y CUELLO',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
          
            [ //4
                'name' => 'CX DE COLUMNA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [ //5
                'name' => 'GINECOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //6
                'name' => 'HEMATOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //7
                'name' => 'ORTOPEDIA Y TRAUMA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //8
                'name' => 'OTORRINOLARINGOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //9
                'name' => 'UROLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //10
                'name' => 'CIRUGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
       
            [  //11
                'name' => 'COUNTRY ANESTESIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //12
                'name' => 'COUNTRY CARDIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //13
                'name' => 'COUNTRY GASTROENTEROLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //14
                'name' => 'COUNTRY MATERNOFETAL',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //15
                'name' => 'COUNTRY ONCOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //16
                'name' => 'COUNTRY RADIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //17
                'name' => 'MATERNO FETAL OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //18
                'name' => 'ONCOLOGIA OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 1
            ],
            [  //19
                'name' => 'SOAT CLINICA HERIDAS',
                'campaign_id' => 1,
                'template_id' => 1
            ],


            [  //20
                'name' => 'CIRUGÍA GENERAL',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //21
                'name' => 'ANESTESIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //22
                'name' => 'ORTOPEDIA TRAUMA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //23
                'name' => 'ORTOPEDIA TRAUMA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //24
                'name' => 'ORTOPEDIA RODILLA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //25
                'name' => 'ORTOPEDIA PIE',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //26
                'name' => 'ORTOPEDIA COLUMNA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //27
                'name' => 'RADIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //28
                'name' => 'OTORRINOLARINGOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //29
                'name' => 'CIRUGIA MAXILOFACIAL',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //30
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //31
                'name' => 'CARDIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //32
                'name' => 'FISIOTERAPIA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //33
                'name' => 'DERMATOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //34
                'name' => 'NEUROCIRUGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            /*[
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],*/
            [  //35
                'name' => 'CIRUGÍA PLÁSTICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //36
                'name' => 'GINECOLOGÍA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //37
                'name' => 'ENDOCRINOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //38
                'name' => 'INFECTOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 1
            ]
                       


        ];

        SpecialityService::insert($specialities);
    }
}
