<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{


public function index()
{
    // Naloži vse lokacije → pisarne → mize → rezervacije
    $locations = Location::with('offices.desks.reservations')->get();

    // Aktivne rezervacije od danes naprej
    $activeReservations = Reservation::with('desk.office.location')
        ->where('date', '>=', now()->toDateString())
        ->orderBy('date')
        ->orderBy('start_time')
        ->get();

    return view('dashboard', compact('locations', 'activeReservations'));
}

 
public function store(Request $request)
{
    $data = $request->validate([
        'desk_id' => 'required|exists:desks,id',
        'user_name' => 'required|string',
        'date' => 'required|date',
        'start_time' => 'required',
        'end_time' => 'required|after:start_time',
    ]);

    // Preveri, ali je miza že zasedena za ta datum in čas
    $exists = Reservation::where('desk_id', $data['desk_id'])
        ->where('date', $data['date'])
        ->where(function($q) use ($data) {
            $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
              ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
              ->orWhere(function($q2) use ($data) {
                  $q2->where('start_time', '<=', $data['start_time'])
                     ->where('end_time', '>=', $data['end_time']);
              });
        })
        ->exists();

    if ($exists) {
        return back()->withInput()->withErrors(['desk_id' => 'Ta miza je že zasedena za izbrani termin']);
    }

    $reservation = Reservation::create($data);

    return redirect()->route('reservation.success', $reservation);
}

    public function success(Reservation $reservation)
    {
        $reservation->load('desk.office.location');
        return redirect()->route('dashboard')->with('successReservation', $reservation);
    }

      public function list()
    {
        // naloži aktivne rezervacije od danes naprej
        $reservations = Reservation::with('desk.office.location')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('reservations-list', compact('reservations'));
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.list')
            ->with('success', 'Rezervacija je bila preklicana.');
    }

}
