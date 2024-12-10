<?php

namespace App\Http\Controllers;

use App\Models\ConsultingRoom;
use App\Models\ConsultingroomProcedure;
use Illuminate\Http\Request;

class ConsultingroomProcedureController extends Controller
{
    public function consultingRoomByRoom($consultingRoomId){
        $procedures = ConsultingroomProcedure::where('consultingRoom_id',$consultingRoomId)
                                                ->with('procedure')
                                                ->get()->pluck('procedure');
        return $procedures;
    }

    public function consultingRoomByProcedure($procedureId){
        $consultingRooms = ConsultingroomProcedure::where('procedure_id',$procedureId)
                                                ->with('consultingroom')
                                                ->get();
        return $consultingRooms;
    }

    public function update(Request $request){
        $consultingRoomProcedure = ConsultingroomProcedure::where('consultingRoom_id',$request->consultingRoom)
                                                            ->delete();
        foreach ($request->procedures as $item) {
            $consultingRoomProcedure = new ConsultingroomProcedure();
            $consultingRoomProcedure->consultingRoom_id = $request->consultingRoom;
            $consultingRoomProcedure->procedure_id = $item['id'];
            $consultingRoomProcedure->save();
        }

        return $this->successResponse("Creado");
    }
}
