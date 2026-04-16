<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trajet;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\id;
use function Symfony\Component\Clock\now;

class ReservationController extends Controller
{


    public function store(Request $request)
    {
        $reservation = Reservation::create([
            // 'user_id' => auth()->id(),

            'trajet_id' => $request->trajet_id,
            'nombre_places' => $request->nombre_places,
            'date_voyage' => $request->date_reservation,
            'date_reservation' => now(),
            'user_id' => auth()->user()->id,
            'statut' => 'confirmée'
        ]);

        return redirect()->route('reservation.confirmation', $reservation->id);
    }

    public function confirmation($id)
    {
        $reservation = Reservation::findOrFail($id);

        return view('busbooking.reservation.confirmation', compact('reservation'));
    }

    public function create()
    {
        $trajets = Trajet::all();
        return view('busbooking.reservation.create', compact('trajets'));
    }
    public function annuler($id)
    {
        $reservation = Reservation::findOrFail($id);

        $reservation->update([
            'statut' => 'annulée'
        ]);

        return redirect()->back()->with('success', 'Réservation annulée avec succès');
    }

    public function index()
    {
        $reservations = Auth::user()->reservations()->with('trajet')
            ->latest()
            ->get();

        return view('busbooking.reservation.index', compact('reservations'));
    }
    public function bonjour()
    {
        return view('busbooking.bonjour');
    }
    public function formulaire(){
        return view ('busbooking.reservation.recherche');
    }

}
