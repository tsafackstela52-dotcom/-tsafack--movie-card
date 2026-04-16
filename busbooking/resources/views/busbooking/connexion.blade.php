@extends('busbooking.base')
@section('contenu')
    @if (session('success'))
        <div class="fixed top-5 right-5 z-50">
            <div class="bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg animate-bounce">
                {{ session('success') }}
            </div>
        </div>
    @endif
    <div class="grid place-items-center pt-30 bg-blue-100">

        <!-- Card -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

            <!-- Logo -->
            <div class="text-center mb-6">
                <img src="images/yu.png" class="w-16 h-16 mx-auto rounded-full shadow">
            </div>

            <!-- Title -->
            <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">
                Connexion à votre compte
            </h2>

            <!-- Form -->
            <form class="space-y-5" action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Email -->
                <div class="relative">
                    <i class="fa fa-envelope absolute top-3.5 left-3 text-gray-400"></i>
                    <input type="email" name="email" placeholder="Adresse email"
                        class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition">
                </div>
                @error('email')
                    <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                @enderror

                <!-- Password -->
                <div class="relative">
                    <i class="fa fa-lock absolute top-3.5 left-3 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Mot de passe"
                        class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:border-blue-400 focus:ring-1 focus:ring-blue-400 outline-none transition">
                </div>
                @error('password')
                    <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                @enderror

                <!-- Options -->
                <div class="flex justify-between items-center text-sm">
                    <label class="flex items-center space-x-2 text-gray-600">
                        <input type="checkbox" class="accent-blue-500">
                        <span>Se souvenir</span>
                    </label>
                    <a href="#" class="text-blue-500 hover:underline">
                        Mot de passe oublié ?
                    </a>
                </div>

                <!-- Button -->
                <button type="submit" class="bg-blue-500 mt-7 block mx-auto text-white px-4 py-2 rounded">se
                    connecter
                </button>

            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="px-3 text-gray-400 text-sm">ou</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <!-- Social -->
            <div class="flex justify-center gap-4">
                <button class="p-3 bg-gray-100 rounded-full hover:bg-gray-200 transition">
                    <i class="fab fa-google text-red-500"></i>
                </button>
                <button class="p-3 bg-gray-100 rounded-full hover:bg-gray-200 transition">
                    <i class="fab fa-facebook text-blue-600"></i>
                </button>
            </div>

            <!-- Register -->
            <p class="text-center text-sm text-gray-600 mt-6">
                Pas de compte ?
                <a href="{{ route('inscription') }}" class="text-blue-500 font-medium hover:underline">
                    S'inscrire
                </a>
            </p>

        </div>

    </div>
@endsection
