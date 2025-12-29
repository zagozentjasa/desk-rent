<?php

namespace App\Http\Controllers;
use App\Models\Office;
use App\Models\Reservation;
use Illuminate\Http\Request;

class OfficeController extends Controller {
    public function desksWithStatus(Office $office, Request $request){
        $request->validate(['date'=>'required|date']);
        $desks = $office->desks()->get();
        $reservations = Reservation::where('date',$request->date)->whereIn('desk_id',$desks->pluck('id'))->get()->keyBy('desk_id');

        $desksWithStatus = $desks->map(function($desk) use($reservations){
            return [
                'id'=>$desk->id,
                'name'=>$desk->name,
                'status'=> isset($reservations[$desk->id]) ? 'reserved':'available'
            ];
        });
        return response()->json($desksWithStatus);
    }
}
