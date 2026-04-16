@extends('busbooking.base')

@section('contenu')
    <div class=" pt-30 px-6 py-4">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Trajets</h1>
            <a href="{{ route('admin.trajets.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                + Ajouter un trajet
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($trajets as $trajet)
                <div class="bg-white shadow-lg rounded-xl p-5 hover:shadow-xl transition">
                    <div class="flex justify-between items-center mb-3">
                        <h2 class="text-xl font-semibold text-gray-700">{{ $trajet->ville_depart }} →
                            {{ $trajet->ville_arrivée }}</h2>
                        <span
                            class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($trajet->date_trajet)->format('d M Y') }}</span>
                    </div>

                    <p class="text-gray-600 mb-2"><strong>Heure : </strong>{{ $trajet->heure_depart }}</p>
                    <p class="text-gray-600 mb-2"><strong>Prix : </strong>{{ number_format($trajet->prix, 2) }} FCFA</p>
                    <p class="text-gray-600 mb-4"><strong>Places disponibles : </strong>{{ $trajet->places_disponibles }}
                    </p>

                    <div class="flex justify-between">
                        <a href="{{ route('admin.trajets.edit', $trajet->id) }}"
                            class="text-blue-600 hover:text-blue-800 font-medium">Modifier</a>

                        <form action="{{ route('admin.trajets.destroy', $trajet->id) }}" method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Supprimer</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="mt-6">
                        {{ $trajets->links() }}
                    </div>

@endsection
