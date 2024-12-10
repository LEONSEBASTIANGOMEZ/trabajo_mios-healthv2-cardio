<?php

use Illuminate\Database\Seeder;
use App\Models\Type_request;

class TypeRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Type_request::create([
            'name' => 'Cierre de agenda'
        ]);
        Type_request::create([
            'name' => 'Cambio especialista'
        ]);
    }
}
