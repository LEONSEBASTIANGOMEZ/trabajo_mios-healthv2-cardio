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
       
        $templates= [
            [
                'name' => 'Clínica Country - Oncología',
                'data' => '{"name": "Oncología"}'
            ]                      

        ];

        Template::insert($templates);
    }
}
