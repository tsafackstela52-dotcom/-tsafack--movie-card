@extends('busbooking.base')

@section('contenu')
<div class="max-w-4xl mx-auto mt-10">
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 flex items-center gap-3">
            ✏️ Modifier le trajet
        </h1>

        <!-- Affichage des erreurs -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.trajets.update', $trajet->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')


            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Ville de départ</label>
                    <input type="text" name="ville_depart" value="{{ old('ville_depart', $trajet->ville_depart) }}"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Ville d'arrivée</label>
                    <input type="text" name="ville_arrivée" value="{{ old('ville_arrivee', $trajet->ville_arrivee) }}"
    class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Date du trajet</label>
                    <input type="date" name="date_depart" value="{{ old('date_depart', $trajet->date_depart) }}"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Heure du départ</label>
                    <input type="time" name="heure_depart" value="{{ old('heure_depart', $trajet->heure_depart) }}"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Prix (FCFA)</label>
                    <input type="number" name="prix" value="{{ old('prix', $trajet->prix) }}"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm" required>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Places disponibles</label>
                    <input type="number" name="places_total" value="{{ old('places_total', $trajet->places_disponibles) }}"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm" required>
                </div>
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.trajets.index') }}"
                   class="px-6 py-3 bg-gray-200 hover:bg-gray-300 rounded-xl font-semibold transition shadow-sm">
                   ← Retour à la liste
                </a>
                <button type="submit"
                   class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold shadow-lg transition transform hover:scale-105">
                   Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
