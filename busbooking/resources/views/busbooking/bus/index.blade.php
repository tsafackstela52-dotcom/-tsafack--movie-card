@extends('busbooking.base')
@section('contenu')
@extends('busbooking.base')

@section('contenu')
<div class="pt-20 max-w-6xl mx-auto mt-10">
    <h1 class="text-3xl font-bold mb-6">Liste des Bus</h1>

    <a href="{{ route('bus.create') }}"
       class="mb-4 inline-block px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
       + Ajouter un bus
    </a>

    <table class="min-w-full bg-white shadow-md rounded-xl overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-3 px-6 text-left">#</th>
                <th class="py-3 px-6 text-left">Numéro du bus</th>
                <th class="py-3 px-6 text-left">Capacité</th>
                <th class="py-3 px-6 text-left">État</th>
                <th class="py-3 px-6 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bus as $b)
            <tr class="border-b">
                <td class="py-3 px-6">{{ $b->id }}</td>
                <td class="py-3 px-6">{{ $b->num_bus }}</td>
                <td class="py-3 px-6">{{ $b->capacité }}</td>
                <td class="py-3 px-6">{{ $b->etat }}</td>
                <td class="py-3 px-6 space-x-2">
                    <a href="{{ route('bus.edit', $b->id) }}"
                       class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition">Modifier</a>

                    <form action="{{ route('bus.destroy', $b->id) }}" method="POST" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition"
                            onclick="return confirm('Voulez-vous vraiment supprimer ce bus ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4">Aucun bus trouvé.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-6">
        {{ $bus->links() }}
    </div>
</div>
@endsection

