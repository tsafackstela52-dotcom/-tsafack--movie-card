@extends('busbooking.base')

@section('contenu')
    <div class="min-h-screen bg-blue-100 py-10">

        <div class="max-w-5xl mx-auto px-4">

            <!-- HEADER PROFILE -->
            <div class="bg-white rounded-3xl mt-30 shadow-lg p-8 mb-8">

                <div class="flex items-center gap-6">

                    <!-- AVATAR -->
                    <div
                        class="w-20 h-20 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-3xl font-bold shadow">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <!-- INFOS -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            {{ $user->nom }}
                        </h2>
                        <p class="text-gray-500">
                            {{ $user->email }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- STATS -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">

                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
                    <p class="text-gray-500 text-sm">Réservations</p>
                    <p class="text-2xl font-bold text-blue-600">
                        {{ $user->reservations->count() }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
                    <p class="text-gray-500 text-sm">Total dépensé</p>
                    <p class="text-2xl font-bold text-green-600">
                        {{ $user->reservations->sum(fn($r) => $r->trajet->prix * $r->nombre_places) }} FCFA
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
                    <p class="text-gray-500 text-sm">Compte créé</p>
                    <p class="text-lg font-semibold text-gray-700">
                        {{ $user->created_at->format('d M Y') }}
                    </p>
                </div>

            </div>

            <!-- INFOS DETAIL -->
            <div class="bg-white rounded-2xl shadow p-6 mb-8">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Informations personnelles
                </h3>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>
                        <label class="text-sm text-gray-500">Nom complet</label>
                        <p class="font-semibold text-gray-800">{{ $user->nom }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-500">Email</label>
                        <p class="font-semibold text-gray-800">{{ $user->email }}</p>
                    </div>

                </div>

            </div>

            <!-- ACTIONS -->
            <div class="flex flex-wrap gap-4">

                <a href="{{ route('reservations.index') }}"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 transition shadow">
                    🎟️ Mes réservations
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="bg-gray-200 px-6 py-3 rounded-xl hover:bg-gray-300 transition shadow">
                    ✏️ Modifier profil
                </a>


                </form>

            </div>

        </div>

    </div>
@endsection
