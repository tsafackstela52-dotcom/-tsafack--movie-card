<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{


    protected $fillable = ['capacité','num_bus','etat'];
    public function trajets(){
        return $this->hasMany(Trajet::class);
    }

    public function users(){
        return $this->belongsTo(User::class);
    }
}
