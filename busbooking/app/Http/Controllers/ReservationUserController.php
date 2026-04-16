<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Trajet;
use Illuminate\Support\Facades\Auth;

class ReservationUserController extends Controller
{
// Voir toutes les réservations
    public function index()
    {
        $reservations = Reservation::with(['trajet', 'user'])
            ->latest()
            ->paginate(10);

        return view('busbooking.reservations.index', compact('reservations'));
    }

    // Annuler une réservation
    public function cancel(Reservation $reservation)
    {
        $reservation->update([
            'statut' => 'Annulé'
        ]);

        return back()->with('success', 'Réservation annulée avec succès');
    }
}

