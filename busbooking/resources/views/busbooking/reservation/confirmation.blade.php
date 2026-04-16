@extends('busbooking.base')

@section('title','Détails réservation')

@section('contenu')

<div class=" pt-30 min-h-screen flex items-center justify-center bg-gray-100 py-10">

    <div class="ticket bg-white shadow-xl rounded-2xl p-8 max-w-lg w-full">

        {{-- MESSAGE --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- TITRE --}}
        @if($reservation->statut == 'annulée')

            <h1 class="text-2xl font-bold text-red-500 text-center mb-2">
                ❌ Réservation annulée
            </h1>

            <p class="text-center text-gray-500 mb-2">
                Cette réservation a été annulée
            </p>

            <p class="text-center text-red-500 text-sm mb-4">
                Ce billet est invalide et ne peut pas être utilisé
            </p>

        @else

            <h1 class="text-2xl font-bold text-green-600 text-center mb-2">
                ✅ Réservation confirmée
            </h1>

            <p class="text-center text-gray-500 mb-6">
                Votre billet a été réservé avec succès
            </p>

        @endif

        {{-- INFOS --}}
        <div class="space-y-4">

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Numéro</span>
                <span class="font-semibold">#{{ $reservation->id }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Nom</span>
                <span class="font-semibold">{{ $reservation->user->nom }}</span>
            </div>
             <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">prenom</span>
                <span class="font-semibold">{{ $reservation->user->prenom }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Trajet</span>
                <span class="font-semibold">
                    {{ $reservation->trajet->ville_depart }} →
                    {{ $reservation->trajet->ville_arrivée }}
                </span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Date</span>
                <span class="font-semibold">{{ $reservation->date_reservation }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Heure</span>
                <span class="font-semibold">{{ $reservation->trajet->heure_depart }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Places</span>
                <span class="font-semibold">{{ $reservation->nombre_places }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Prix total</span>
                <span class="font-bold text-blue-600">
                    {{ $reservation->nombre_places * $reservation->trajet->prix }} FCFA
                </span>
            </div>

            <div class="flex justify-between pt-2">
                <span class="text-gray-500">Statut</span>
                <span class="{{ $reservation->statut == 'annulée' ? 'text-red-500' : 'text-green-600' }}">
                    {{ $reservation->statut }}
                </span>
            </div>

        </div>

        {{-- ACTIONS --}}
        <div class="mt-6 flex justify-between items-center flex-wrap gap-2">

            <a href="/" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
                ← Accueil
            </a>

            <div class="flex gap-2 flex-wrap">

                {{-- IMPRIMER --}}
                @if($reservation->statut != 'annulée')
                    <button onclick="window.print()"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                        🖨️ Imprimer
                    </button>
                @else
                    <span class="bg-gray-300 text-gray-600 px-4 py-2 rounded-lg cursor-not-allowed">
                        🚫 Impression indisponible
                    </span>
                @endif

                {{-- ANNULER --}}
                @if($reservation->statut != 'annulée')
                <form action="{{ route('reservation.annuler', $reservation->id) }}" method="POST">
                    @csrf
                    <button
                        onclick="return confirm('Voulez-vous vraiment annuler cette réservation ?')"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                        ❌ Annuler
                    </button>
                </form>
                @endif

                {{-- RE-RESERVER --}}
                @if($reservation->statut == 'annulée')
                <form action="{{ route('reservation.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="trajet_id" value="{{ $reservation->trajet_id }}">
                    <input type="hidden" name="date_voyage" value="{{ $reservation->date_voyage }}">
                    <input type="hidden" name="nombre_places" value="{{ $reservation->nombre_places }}">

                    <button
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                        🔁 Réserver à nouveau
                    </button>
                </form>
                @endif

            </div>

        </div>

    </div>

</div>

{{-- BLOQUER impression si annulée --}}
@if($reservation->statut == 'annulée')
<script>
    window.print = function() {
        alert("Impossible d'imprimer un billet annulé");
    }
</script>
@endif

{{-- STYLE IMPRESSION --}}
<style>
@media print {

    body * {
        visibility: hidden;
    }

    .ticket, .ticket * {
        visibility: visible;
    }

    .ticket {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
    }

}
</style>

@endsection
