<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'date_reservation',
        'nombre_places',
        'trajet_id',
        'user_id',
        'date_depart',
        'statut',

    ];
    public function trajets()
    {
        return $this->belongsTo(Trajet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }
    // Scope pratique pour filtrer les réservations d'un utilisateur
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
