<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Client\Request as ClientRequest;
use App\Models\User;
use Illuminate\Container\Attributes\Auth as AttributesAuth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Trajet;

class AuthController extends Controller
{
    public function accueil()
    {
        return view('busbooking.home');
    }
    // afficher l'inscription
    public function showRegister()
    {
        return view('busbooking.inscription');
    }
    // traite l'inscription
    public function inscription(Request $request)
    {
        $datas = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // dd($datas);
        // cree la table User dans la base de données
        User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'voyageur',
        ]);
        // redirection vers la page de connexion avec message
        return redirect('/connexion')->with('success', 'Inscription reussie! Vous pouvez maintenant vous connecter');
    }
    // traite la connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        // verification du role et redirection
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('accueil')->with('success', 'compte crée');
        }
        return back()->withErrors(['email' => 'identifiants incorrects']);
    }
    // dashboard
    public function adminDashboard()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('accueil')->with('error', 'Accès refusé');
        }

        return view('busbooking.admin.dashboard');
    }
    public function voyageurDashboard()
    {
        return view('voyageur.dashboard');
    }
    // affiche le formulaire de connexion
    public function connexion()
    {
        return view('busbooking.connexion');
    }
    public function deconnexion()
    {
        Auth::logout();
        return redirect()->route('accueil');
    }
}
