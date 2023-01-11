<?php

use Illuminate\Database\Seeder;
use  App\Models\Roles;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Roles::create([
            'name' => 'adim'
        ]);
        Roles::create([
            'name' => 'agent'
        ]);
        Roles::create([
            'name' => 'doctor'
        ]);
    }
}
//Id rol, nombre del rol, id camp, nombre de la camp
