<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trajet;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Bus;
class AdminController extends Controller
{


    public function index()
    {

    $trajetsCount = Trajet::count();
    $usersCount = User::count();
    $reservationsCount = Reservation::count();
        $busCount = Bus::count();

    return view('busbooking.admin.dashboard', [
        'trajetsCount' => $trajetsCount,
        'usersCount' => $usersCount,
        'reservationsCount' => $reservationsCount,
         'busCount' => $busCount,
    ]);
}
}
