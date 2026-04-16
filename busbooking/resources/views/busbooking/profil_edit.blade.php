@extends('busbooking.base')
@section('contenu')
<div class="min-h-screen bg-blue-100 flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-3xl p-10 w-full max-w-md mx-4">

        <!-- TITRE -->
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            ✏️ Modifier mon profil
        </h2>

        <!-- MESSAGE DE SUCCÈS -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 text-center font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORMULAIRE -->
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf

            <div>
                <label class="text-gray-500 font-medium mb-1 block">Nom complet</label>
                <input type="text" name="nom" value="{{ $user->nom }}"
                    class="w-full p-4 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition shadow-sm">
            </div>

            <div>
                <label class="text-gray-500 font-medium mb-1 block">Email</label>
                <input type="email" name="email" value="{{ $user->email }}"
                    class="w-full p-4 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 transition shadow-sm">
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold tracking-wide hover:scale-[1.02] hover:shadow-lg transition duration-200">
                Enregistrer les modifications
            </button>
        </form>

        <!-- LIEN RETOUR -->
        <div class="mt-6 text-center">
            <a href="{{ route('profile') }}" class="text-blue-600 hover:underline font-medium">
                ← Retour à mon profil
            </a>
        </div>

    </div>

</div>
@endsection
