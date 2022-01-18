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

        /*$sql = "ALTER TABLE temporal_schedules MODIFY COLUMN client_id bigint; ALTER TABLE temporal_schedulle MODIFY COLUMN procedure_id bigint";
        DB::unprepared($sql);*/

        //$this->call(TemplateSeeder::class);
        $this->call(CampaignSeeder::class);   
        $this->call(TemplateSeeder::class);           
        $this->call(SpecialityServiceSeeder::class);   
        $this->call(ProcedureSeeder::class);   
        $this->call(ConsultingRoomSeeder::class);  
        $this->call(ParameterTypeSeeder::class);  
        $this->call(ParameterSeeder::class);  
        $this->call(TipificationSeeder::class);  

        //$this->call(ProcedureSeeder::class);   

        /*$this->call(ApplicationParameterSeeder::class);
        $this->call(CampaignSeeder::class);
        $this->call(GeneralParameterTypeSeeder::class);
        $this->call(GeneralParameterSeeder::class);
        $this->call(FilterSeeder::class);
        $this->call(ParameterSeeder::class);
        $this->call(SimulatorSeeder::class);*/
        //$this->call(ManagementGroupSeeder::class);
        //$this->call(ManagementElementSeeder::class);





    }




}
