<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
     protected $fillable = [
        'ville_depart',
        'ville_arrivée',
        'date_depart',
        'heure_depart',
        'prix',
        'bus_id',
           'places_total',
           'user_id',
           'compagnie'
    ];
    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
//     public function trajet()
// {
//     return $this->belongsTo(Trajet::class);
// }
}
