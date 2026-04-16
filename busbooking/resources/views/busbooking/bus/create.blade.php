 @extends('busbooking.base')
 @section('title', "creation d'un bus")
@extends('busbooking.base')

@section('contenu')
<div class=" pt-20 max-w-4xl mx-auto mt-10">
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Ajouter un bus</h1>

        @if ($errors->any())
        <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('bus.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Numéro du bus</label>
                <input type="text" name="num_bus" value="{{ old('num_bus') }}"
                    class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none transition shadow-sm" required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Capacité</label>
                <input type="number" name="capacité" value="{{ old('capacité') }}"
                    class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500 focus:outline-none transition shadow-sm" required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">État</label>
                <select name="etat"
                    class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition shadow-sm" required>
                    <option value="Disponible" {{ old('etat') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="Indisponible" {{ old('etat') == 'Indisponible' ? 'selected' : '' }}>Indisponible</option>
                </select>
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit"
                   class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold shadow-lg transition transform hover:scale-105">
                   Ajouter le bus
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
