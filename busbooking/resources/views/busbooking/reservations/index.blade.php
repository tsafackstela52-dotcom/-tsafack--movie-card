@extends('busbooking.base')

@section('contenu')
<div class="max-w-7xl mx-auto mt-10 px-4">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">📊 Réservations</h1>
            <p class="text-gray-500">Gestion complète des réservations clients</p>
        </div>
    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <h3 class="text-gray-500 text-sm">Total réservations</h3>
            <p class="text-2xl font-bold text-blue-600">{{ $reservations->total() }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <h3 class="text-gray-500 text-sm">Confirmées</h3>
            <p class="text-2xl font-bold text-green-600">
                {{ $reservations->where('statut','Confirmé')->count() }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
            <h3 class="text-gray-500 text-sm">Annulées</h3>
            <p class="text-2xl font-bold text-red-600">
                {{ $reservations->where('statut','Annulé')->count() }}
            </p>
        </div>

    </div>

    <!-- TABLE CONTAINER -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

        <!-- TABLE HEADER -->
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-700">Liste des réservations</h2>
        </div>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-4">Client</th>
                        <th class="p-4">Trajet</th>
                        <th class="p-4">Places</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Statut</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($reservations as $reservation)
                        <tr class="hover:bg-gray-50 transition">

                            <!-- USER -->
                            <td class="p-4 font-medium text-gray-800">
                                {{ $reservation->user->name ?? 'Utilisateur' }}
                            </td>

                            <!-- TRAJET -->
                            <td class="p-4 text-gray-600">
                                {{ $reservation->trajet->ville_depart }} →
                                {{ $reservation->trajet->ville_arrivée }}
                            </td>

                            <!-- PLACES -->
                            <td class="p-4">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                    {{ $reservation->nombre_places }} places
                                </span>
                            </td>

                            <!-- DATE -->
                            <td class="p-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($reservation->date_depart)->format('d M Y') }}
                            </td>

                            <!-- STATUS -->
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($reservation->statut === 'Confirmé') bg-green-100 text-green-700
                                    @elseif($reservation->statut === 'Annulé') bg-red-100 text-red-700
                                    @else bg-yellow-100 text-yellow-700
                                    @endif">
                                    {{ $reservation->statut }}
                                </span>
                            </td>

                            <!-- ACTION -->
                            <td class="p-4 text-right">

                                @if($reservation->statut !== 'Annulé')
                                <form action="{{ route('admin.reservations.cancel', $reservation->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <button
                                        onclick="return confirm('Annuler cette réservation ?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition shadow">
                                        ❌ Annuler
                                    </button>
                                </form>
                                @else
                                    <span class="text-gray-400 text-xs">Déjà annulé</span>
                                @endif

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-10 text-gray-400">
                                🚫 Aucune réservation trouvée
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $reservations->links() }}
    </div>

</div>
@endsection
