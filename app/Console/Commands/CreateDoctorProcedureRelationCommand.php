<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Procedure;
use App\Models\ProcedureSpecialityService;
use App\Models\SpecialityService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateDoctorProcedureRelationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'insert:data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $companies = Company::pluck("id", "code")->toArray();
            $specialties = SpecialityService::pluck("id", "code")->toArray();
            $procedures = Procedure::pluck("id", "code")->toArray();

            $data = [];
            $dataF = [];
            foreach ($data as $row) {
                foreach ($row[2] as $company) {
                    $procedureS = ProcedureSpecialityService::where(
                        "speciality_service_id",
                        $specialties[$row[1]]
                    )->where("procedure_id", $procedures[$row[0]])
                    ->whereNull("deleted_at")->first();
                    if ($procedureS) {
                        $dataF[] = [
                            "company_id" => $companies[$company],
                            "procedure_id" => $procedureS->id,
                            "type_company" => $row[3],
                            "state_procedure" => 'CONTRATO INSTITUCIONAL',
                            "created_at" => now(),
                            "updated_at" => now()
                        ];
                    }
                }
            }
            DB::table("company_procedure")->insert($dataF);
        } catch (\Exception $e) {
            DB::rollBack();
            dd("{$e->getMessage()}\n{$e->getTraceAsString()}");
        }
        DB::commit();
    }
}
