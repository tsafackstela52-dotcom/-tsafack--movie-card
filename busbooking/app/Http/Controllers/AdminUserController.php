<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::withCount('reservations')->paginate(10);

        return view('busbooking.admin.users.index', compact('users'));
    }

    public function block(User $user)
    {
        $user->update(['status' => 'bloqué']);
        return back()->with('success', 'Utilisateur bloqué');
            if(auth()->user()->status === 'bloqué'){
    abort(403, 'Votre compte est bloqué');
}
    }

    public function unblock(User $user)
    {
        $user->update(['status' => 'actif']);
        return back()->with('success', 'Utilisateur débloqué');
    }
    // Autres méthodes (index, edit, etc.)

    public function destroy(User $user)
    {
        // Sécurité : empêcher l'admin de se supprimer lui-même
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', "Vous ne pouvez pas supprimer votre propre compte !");
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur supprimé avec succès !");
    }
}
