@extends('busbooking.base')
@section('contenu','mes_reservations')
    <div class=" bg-white max-w-6xl mx-auto px-4 py-8">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Mes réservations
                </h1>
                <p class="text-gray-500">
                    Retrouvez tous vos trajets réservés
                </p>
            </div>

            <span class="bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm">
                {{ $reservations->count() }} réservation(s)
            </span>
        </div>

        <!-- GRID -->
        <div class="grid md:grid-cols-2 gap-6">

            @forelse($reservations as $reservation)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-6 border border-gray-100">

                    <!-- TOP -->
                    <div class="flex justify-between items-center mb-4">

                        <h2 class="text-lg font-semibold text-gray-800">
                            {{ $reservation->trajet->ville_depart }} →
                            {{ $reservation->trajet->ville_arrivée }}
                        </h2>

                        <span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full">
                            Confirmée
                        </span>

                    </div>

                    <!-- INFOS -->
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-4">

                        <div>📅 {{ $reservation->date_voyage }}</div>
                        <div>⏰ {{ $reservation->trajet->heure_depart }}</div>

                        <div>👤 {{ $reservation->nombre_places }} place(s)</div>
                        <div>💰 {{ $reservation->trajet->prix }} FCFA</div>

                    </div>

                    <!-- TOTAL -->
                    <div class="flex justify-between items-center mb-5">

                        <span class="text-gray-500 text-sm">
                            Total payé
                        </span>

                        <span class="text-xl font-bold text-blue-600">
                            {{ $reservation->trajet->prix * $reservation->nombre_places }} FCFA
                        </span>

                    </div>

                    <!-- ACTION -->
                    <form action="{{ route('reservation.annuler', $reservation->id) }}" method="POST">
                        @csrf

                        <button onclick="return confirm('Voulez-vous annuler cette réservation ?')"
                            class="w-full bg-red-500 text-white py-2 rounded-xl font-semibold hover:bg-red-600 transition">
                            Annuler
                        </button>
                    </form>

                </div>

            @empty

                <!-- EMPTY -->
                <div class="col-span-2 text-center py-16">

                    <div class="text-6xl mb-4">📭</div>

                    <p class="text-gray-500 text-lg">
                        Aucune réservation trouvée
                    </p>

                    <p class="text-gray-400 text-sm mt-2">
                        Réservez un trajet pour le voir apparaître ici
                    </p>

                </div>
            @endforelse

        </div>

    </div>

