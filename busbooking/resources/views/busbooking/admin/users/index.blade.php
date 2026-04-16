@extends('busbooking.base')

@section('contenu')
    <div class=" pt-7 max-w-7xl mx-auto mt-10 px-4">

        <h1 class="text-3xl font-bold mb-6">👥 Gestion des utilisateurs</h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach ($users as $user)
                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">

                    <h2 class="text-xl font-semibold">{{ $user->nom }}</h2>
                    <p class="text-gray-500">{{ $user->email }}</p>

                    <p class="mt-2 text-sm text-gray-600">
                        🎟️ {{ $user->reservations_count }} réservations
                    </p>

                    <span
                        class="inline-block mt-3 px-3 py-1 rounded-full text-xs
                {{ $user->status === 'actif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $user->status }}
                    </span>

                    <div class="mt-4 flex justify-between">

                        @if ($user->status === 'actif')
                            <form action="{{ route('admin.users.block', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="bg-red-500 text-white px-3 py-1 rounded">
                                    Bloquer
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.users.unblock', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="bg-green-500 text-white px-3 py-1 rounded">
                                    Débloquer
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')"
                                class="px-4 py-2 bg-red-500 text-white rounded-xl shadow hover:bg-red-600 transition">
                                Supprimer
                            </button>
                        </form>

                    </div>

                </div>
            @endforeach

        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>

    </div>
@endsection
