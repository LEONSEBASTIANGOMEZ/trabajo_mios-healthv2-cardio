<?php

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       //'data' => '{"name": "Oncología"}'
        $templates= [
            [
                'name' => 'Sin datos adicionales',
                'data' => 
                '{}'
            ] ,            
            [
                'name' => 'Clinica Country - Oncologia',
                'data' => '{}'
            ] ,
            [
                'name' => 'Clinica Country - Cardiologia',
                'data' => '{}'
            ] ,
            [
                'name' => 'Clinica Country - Radiologia',
                'data' => '{}'
            ] ,
            [
                'name' => 'Clinica Country - Materno fetal',
                'data' => '{}'
            ] ,
            [
                'name' => 'C La colina',
                'data' => '{}'
            ] ,
            [
                'name' => 'Soat y clinica de heridas',
                'data' => '{}'
            ] ,
            [
                'name' => 'C country PET',
                'data' => '{}'
            ] ,
            [
                'name' => 'C country Neumologia ',
                'data' => '{}'
            ] ,
            [
                'name' => 'C Country anestesiologia',
                'data' => '{}'
            ] ,
            [
                'name' => 'C country gastroenterologia',
                'data' => '{}'
            ] ,
            [
                'name' => 'Consultorios medicos COP',
                'data' => '{}'
            ] ,
            [
                'name' => 'Procedimiento de menores',
                'data' => '{}'
            ] ,
            [
                'name' => 'Materno fetal office park ',
                'data' => '{}'
            ] ,
            [
                'name' => 'Oncologia office park',
                'data' => '{}'
            ] 
                    

        ];

        Template::insert($templates);


        //apiServer:  "drop"

        /*{
            "id": 119,
            "type": "options",
            "key": "sites",
            "controlType": "dropdown-request",
            "apiServe": "health",
            "label": "Lugar de Trabajo",
            "disabled": false,
            "required": true,
            "canAdd": false,
            "options": [
            {
            "id": null,
            "name": null
            }
            ],
            "minLength": 1,
            "maxLength": 1000,
            "inReport": true,
            "preloaded": false,
            "isFather": false,
            "dependencies": [],
            "cols": 1,
            "editRoles": [
            "solicitante",
            "responsable_bpms"
            ],
            "seeRoles": [
            "solicitante",
            "responsable_bpms"
            ]
            },*/
    }
}
