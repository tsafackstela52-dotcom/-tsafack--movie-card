<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;


class BusController extends Controller
{
    // Afficher la liste des bus
    public function index(){
        $bus = Bus::paginate(5); // Pagination
        return view('busbooking.bus.index', compact('bus'));
    }

    // Formulaire création
    public function create(){
        return view('busbooking.bus.create');
    }

    // Enregistrement d'un nouveau bus
    public function store(Request $request){
        $validated = $request->validate([
            'num_bus' => 'required|string|max:255|unique:buses,num_bus',
            'capacité' => 'required|integer|min:1',
            'etat' => 'required|string|max:100',
        ]);

        Bus::create($validated);
        return to_route('bus.index')->with('success', 'Bus ajouté avec succès !');
    }

    // Formulaire modification
    public function edit(Bus $bus){
        return view('busbooking.bus.edit', compact('bus'));
    }

    // Mise à jour du bus
    public function update(Request $request, Bus $bus){
        $validated = $request->validate([
            'num_bus' => 'required|string|max:255|unique:buses,num_bus,' . $bus->id,
            'capacité' => 'required|integer|min:1',
            'etat' => 'required|string|max:100',
        ]);

        $bus->update($validated);
        return to_route('bus.index')->with('success', 'Bus modifié avec succès !');
    }

    // Supprimer un bus
    public function destroy(Bus $bus){
        $bus->delete();
        return to_route('bus.index')->with('success', 'Bus supprimé avec succès !');
    }
}
