@extends('busbooking.base')
@section('contenu')

<div class="pt-20 max-w-2xl mx-auto mt-10">
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <h1 class="text-3xl font-bold mb-6">✏️ Modifier le bus</h1>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('bus.update', $bus->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-semibold">Numéro du bus</label>
                <input type="text" name="num_bus" value="{{ old('num_bus', $bus->num_bus) }}"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Capacité</label>
                <input type="number" name="capacité" value="{{ old('capacité', $bus->capacité) }}"
                       class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">État</label>
                <select name="etat" class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500" required>
                    <option value="Disponible" {{ old('etat', $bus->etat) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="Indisponible" {{ old('etat', $bus->etat) == 'Indisponible' ? 'selected' : '' }}>Indisponible</option>
                </select>
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('bus.index') }}"
                   class="px-6 py-3 bg-gray-200 hover:bg-gray-300 rounded-xl font-semibold transition">
                   ← Retour
                </a>
                <button type="submit"
                   class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold">
                   Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
