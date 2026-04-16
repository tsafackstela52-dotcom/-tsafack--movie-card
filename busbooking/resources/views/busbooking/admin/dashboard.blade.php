@extends('busbooking.base')
@section('contenu', 'dashboard.admin')
<div class="min-h-screen  p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Dashboard Admin
        </h1>

        <span class="bg-blue-100 text-blue-600 px-4 py-2 rounded-xl font-semibold">
            👋 {{ auth()->user()->nom }}
        </span>
    </div>

    <!-- STATS -->
    <div class="grid md:grid-cols-3 gap-6 mb-10">

        <!-- TRAJETS -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
            <h2 class="text-black">Total trajets</h2>
            <p class="text-3xl font-bold text-blue-600">
                {{ $trajetsCount }}
            </p>
        </div>

        <!-- RESERVATIONS -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
            <h2 class="text-black">Réservations</h2>
            <p class="text-3xl font-bold text-green-600">
                {{ $reservationsCount }}
            </p>
        </div>

        <!-- USERS -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
            <h2 class="text-black">Utilisateurs</h2>
            <p class="text-3xl font-bold text-purple-600">
                {{ $usersCount }}
            </p>
        </div>

    </div>

    <!-- ACTIONS -->
    <div class="grid md:grid-cols-2 gap-6">

        <!-- AJOUT TRAJET -->
        <a href="{{ route('admin.trajets.index') }}"
            class="bg-blue-600 text-white p-6 rounded-2xl shadow hover:bg-blue-700 transition">
            📋 Gerer les trajets
        </a>

        <!-- VOIR RESERVATIONS -->
        <a href="{{ route('reservation.user.index') }}"
            class="bg-green-600 text-white p-6 rounded-2xl shadow hover:bg-green-700 transition">
            📋 Gerer les reservations
        </a>
        <!-- VOIR BUS -->
        <a href="{{ route('bus.index') }}"
            class="bg-black text-white p-6 rounded-2xl shadow hover:bg-purple-300 transition">
            📋 Gerer les bus
        </a>
        <!-- VOIR USERS -->
        <a href="{{ route('admin.users.index') }}"
            class="bg-white  text-black p-6 rounded-2xl shadow hover:bg-orange-100 transition">
            📋 Gerer les utilisateurs
        </a>

    </div>

</div>

