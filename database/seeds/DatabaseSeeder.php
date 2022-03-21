<?php

//use Database\Seeders\GeneralParametersSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call(CampaignSeeder::class);
        $this->call(TemplateSeeder::class);
        $this->call(SpecialityServiceSeeder::class);
        $this->call(ProcedureSeeder::class);
        $this->call(ConsultingRoomSeeder::class);
        $this->call(ParameterTypeSeeder::class);
        $this->call(ParameterSeeder::class);
        $this->call(TipificationSeeder::class);
    }
}
