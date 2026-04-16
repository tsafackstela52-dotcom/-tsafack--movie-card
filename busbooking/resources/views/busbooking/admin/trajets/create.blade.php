@extends('busbooking.base')

@section('contenu')
    <div class="max-w-4xl mx-auto pt-20 mt-10">
        <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
            <h1 class="text-3xl  text-center pr-7 font-bold text-gray-800 mb-6 flex items-center gap-3 pt-4">
                🚌 Ajouter un nouveau trajet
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

            <form action="{{ route('admin.trajets.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-7">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Ville de départ</label>
                        <input type="text" name="ville_depart" value="{{ old('ville_depart') }}"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Ville d'arrivée</label>
                        <input type="text" name="ville_arrivée" value="{{ old('ville_arrivée') }}"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm"
                            required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Date du trajet</label>
                        <input type="date" name="date_depart" value="{{ old('date_depart') }}"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Heure du départ</label>
                        <input type="time" name="heure_depart" value="{{ old('heure_depart') }}"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm"
                            required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Prix (FCFA)</label>
                        <input type="number" name="prix" value="{{ old('prix') }}"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">Places disponibles</label>
                        <input type="number" name="places_total" value="{{ old('places_total') }}"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm"
                            required>
                    </div>
                    <div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-1">Bus</label>
                            <select name="bus_id" required
                                class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm">
                                <option value="">-- Choisir un bus --</option>
                                @foreach ($buses as $bus)
                                    <option value="{{ $bus->id }}">{{ $bus->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>

                <div class="flex justify-between items-center mt-6">
                    <a href="{{ route('admin.trajets.index') }}"
                        class="px-6 py-3 bg-gray-200 hover:bg-gray-300 rounded-xl font-semibold transition shadow-sm">
                        ← Retour à la liste
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold shadow-lg transition transform hover:scale-105">
                        Ajouter le trajet
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
