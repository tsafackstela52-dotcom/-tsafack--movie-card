<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
{
    $user = Auth::user();

    return view('busbooking.profile', compact('user'));
}
public function edit()
{
    $user = Auth::user();
    return view('busbooking.profil_edit', compact('user'));
}

public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'nom' => 'required|string|max:255',
        'email' => 'required|email',
        'telephone' => 'nullable|string',
    ]);

    $user->update([
        'nom' => $request->nom,
        'email' => $request->email,
        'telephone' => $request->telephone,
    ]);

    return redirect()->route('profile')
        ->with('success', 'Profil mis à jour avec succès');
}
}
