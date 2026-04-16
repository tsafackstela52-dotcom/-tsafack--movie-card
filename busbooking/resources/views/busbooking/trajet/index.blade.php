@extends('busbooking.base')

@section('contenu')
    <div class="max-w-6xl mx-auto px-4 py-10">

        <!-- HEADER -->
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">
                Résultats des trajets
            </h1>

            <div class="inline-block bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-medium">
                {{ request('ville_depart') }} → {{ request('ville_arrivée') }}
            </div>
        </div>

        <!-- GRID -->
        <div class="grid md:grid-cols-2 gap-8">
            {{-- {{ dd($trajets) }} --}}

            @forelse($trajets as $trajet)
                <!-- CARD -->
                <div
                    class="relative bg-white/80 backdrop-blur-lg rounded-3xl shadow-md hover:shadow-2xl transition duration-300 p-6 border border-gray-100 hover:-translate-y-1">

                    <!-- Badge -->
                    <span
                        class="absolute top-4 right-4 bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full font-semibold">
                        Disponible
                    </span>

                    <!-- Trajet -->
                    <h2 class="text-xl font-bold text-gray-800 mb-4">
                        {{ $trajet->ville_depart }}
                        <span class="text-blue-500">→</span>
                        {{ $trajet->ville_arrivée }}
                    </h2>

                    <!-- Infos -->
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 mb-6">

                        <div class="flex items-center gap-2">
                            📅 <span>{{ request('date_depart') }}</span>
                        </div>

                        <div class="flex items-center gap-2">
                            ⏰ <span>{{ $trajet->heure_depart }}</span>
                        </div>

                        <div class="flex items-center gap-2">
                            💰 <span>{{ $trajet->prix }} FCFA</span>
                        </div>

                        <div class="flex items-center gap-2">
                            👤 <span>{{ $nombre_places ?? 1 }} place(s)</span>
                        </div>

                    </div>

                    <!-- Total -->
                    <div class="flex justify-between items-center mb-6 p-4 bg-gray-50 rounded-xl">

                        <span class="text-gray-500 text-sm">
                            Prix total
                        </span>

                        <span class="text-2xl font-bold text-blue-600">
                            {{ $trajet->prix * ($nombre_places ?? 1) }} FCFA
                        </span>

                    </div>
                    {{-- COMPAGNIE --}}
                    <div class="mb-3">
                        <span class="text-xs text-gray-400">Compagnie</span>
                        <p class="font-semibold text-gray-700">
                            {{ $trajet->compagnie ?? 'Non définieF' }}
                        </p>
                    </div>

                    <!-- Bouton -->
                    <form action="{{ route('reservation.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="trajet_id" value="{{ $trajet->id }}">
                        <input type="hidden" name="date_voyage" value="{{ request('date_depart') }}">
                        <input type="hidden" name="nombre_places" value="{{ $nombre_places ?? 1 }}">

                        <button
                            class="w-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold tracking-wide hover:scale-[1.02] hover:shadow-lg transition duration-200">
                            Réserver maintenant
                        </button>
                    </form>

                </div>

            @empty

                <!-- EMPTY STATE -->
                <div class="col-span-2 flex flex-col items-center justify-center py-16 text-center">

                    <div class="text-6xl mb-4">🚌</div>

                    <h2 class="text-xl font-semibold text-gray-600">
                        Aucun trajet trouvé
                    </h2>

                    <p class="text-gray-400 mt-2">
                        Essayez une autre recherche ou modifiez vos critères
                    </p>

                </div>
            @endforelse

        </div>

    </div>
@endsection
