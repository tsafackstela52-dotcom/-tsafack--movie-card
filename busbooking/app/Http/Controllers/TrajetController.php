<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\Reservation;
use App\Models\Bus;

use Illuminate\Http\Request;

use function Pest\Laravel\session;

class TrajetController extends Controller
{
    public function recherche(Request $request)
    {
    //     dd(
    // Trajet::where('date_depart', $request->ville_depart)->get()
    // dd(Trajet::all()->pluck('date_depart'));

        $trajets = Trajet::all();
        $nombre_places = $request->input('nombre_places');
        // DEBUG (à tester)
        // dd($request->all());

        // $trajets = Trajet::where('ville_depart', $request->ville_depart)
        //          ->where('ville_arrivée', $request->ville_arrivée)
        //          ->whereDate('date_depart', '>=', $request->date_depart)
        //          ->where('heure_depart', 'LIKE', $request->heure_depart.'%')
        //          ->get();
// Validation des inputs
        $request->validate([
            'ville_depart' => 'required|string',
            'ville_arrivée' => 'required|string',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'nombre_places' => 'required|integer|min:1',
        ]);

        $villeDepart = $request->ville_depart;
        $villeArrivee = $request->ville_arrivée;
        $dateDepart = $request->date_depart;
        $heureDepart = $request->heure_depart;
        $nombrePlaces = $request->nombre_places;
        // $nombre_places = $request->nombre_places ?? 1;
$trajets = Trajet::where(function($query) use ($villeDepart, $villeArrivee) {
                $query->where('ville_depart', $villeDepart)
                      ->where('ville_arrivée', $villeArrivee);
            })
            ->orWhere(function($query) use ($villeDepart, $villeArrivee) {
                $query->where('ville_depart', $villeArrivee)
                      ->where('ville_arrivée', $villeDepart);
            })
            ->where('date_depart', $dateDepart)
            ->where('heure_depart', 'like', $heureDepart . '%')
            ->get();
            $nombre_places = $request->nombre_places ?? 1;



        return view('busbooking.trajet.index', [
            'trajets' => $trajets,
            'nombre_places' => $nombre_places
        ]);

    }
    public function search(Request $request)

    {
        $nombre_places = $request->input('nombre_places');
        // dd($nombre_places);
        // DEBUG (à enlever après test)
        // dd($request->all());

        $trajets = Trajet::where('ville_depart', $request->ville_depart)
            ->where('ville_arrivée', $request->ville_arrivée)
            ->where('heure_depart', 'LIKE', $request->heure_depart . '%')
            ->get();

        $nombre_places = $request->nombre_places ?? 1;

        return view('busbooking.trajet.index', [
            'trajets' => $trajets,
            'nombre_places' => $nombre_places

        ]);
    }






    public function reserver(Request $request)
    {

        $trajet = Trajet::find($request->trajet_id);

        // calculer les places déjà réservées
        $places_reservees = Reservation::where('trajet_id', $trajet->id)
            ->sum('nombre_places');

        // calculer les places restantes
        $places_restantes = $trajet->places_total - $places_reservees;

        // vérifier si l'utilisateur demande trop de places
        if ($request->nombre_places > $places_restantes) {

            return back()->with('error', 'Pas assez de places disponibles');
        };


        // enregistrer la réservation
        Reservation::create([
            'trajet_id' => $request->trajet_id,
            'nombre_places' => $request->nombre_places,
            'date_voyage' => $request->date_voyage
        ]);

        return back()->with('success', 'Réservation effectuée');
    }
    public function propos()
    {
        return view('busbooking.A_Propos');
    }
    public function contact()
    {
        return view('busbooking.contact');
    }

    public function index()
    {
        $trajets = Trajet::all();
            $trajets = Trajet::orderBy('date_depart')->paginate(5);
        return view('busbooking.admin.trajets.index', compact('trajets'));
    }

    public function create()
    {
        // return view('busbooking.admin.trajets.create');
        $buses = Bus::all(); // récupère tous les bus
    return view('busbooking.admin.trajets.create', compact('buses'));

    }

    // Enregistre un nouveau trajet
    public function store(Request $request)
    {
        $request->validate([
            'ville_depart' => 'required|string|max:100',
            'ville_arrivée' => 'required|string|max:100',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'prix' => 'required|numeric|min:0',
            'places_total' => 'required|integer|min:0',
               'bus_id' => 'required|exists:buses,id',

        ]);

        Trajet::create([
    'ville_depart' => $request->input('ville_depart'),
    'ville_arrivée' => $request->input('ville_arrivée'),
    'date_depart' => $request->input('date_depart'),
    'heure_depart' => $request->input('heure_depart'),
    'prix' => $request->input('prix'),
    'compagnie' => $request->compagnie,
    'places_total' => $request->input('places_total'),
     'bus_id' => $request->bus_id,
      'user_id' => auth()->id()
]);

        return redirect()->route('admin.trajets.index')->with('success', 'Trajet ajouté avec succès.');
    }

    // Formulaire pour modifier un trajet
    public function edit($id)
    {
        $trajet = Trajet::findOrFail($id);
        return view('busbooking.admin.trajets.edit', compact('trajet'));
    }

    // Met à jour un trajet
    public function update(Request $request, $id)
    {
        $request->validate([
            'ville_depart' => 'required|string|max:100',
            'ville_arrivée' => 'required|string|max:100',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'prix' => 'required|numeric|min:0',
            'places_total' => 'required|integer|min:0'
        ]);

        $trajet = Trajet::findOrFail($id);
        $trajet->update($request->all());

        return redirect()->route('admin.trajets.index')->with('success', 'Trajet modifié avec succès.');
    }

    // Supprime un trajet
    public function destroy($id)
    {
        $trajet = Trajet::findOrFail($id);
        $trajet->delete();
        return redirect()->route('admin.trajets.index')->with('success', 'Trajet supprimé avec succès.');
    }
}
