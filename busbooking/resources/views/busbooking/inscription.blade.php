@extends('busbooking.base')
@section('contenu')

    {{-- BAR DE NAVIGATION  --}}
    <section class="bg-blue-100 mt-25">


        <div class="bg-gradient-to-br from-blue-100 to-gray-100">

            <div class="min-h-screen flex items-center justify-center">

                <div class="flex w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden">

                    <!-- LOGO -->
                    <div
                        class="hidden md:flex flex-col justify-center items-center w-1/2 bg-white text-black p-10">

                        <h1 class="text-4xl text-black font-bold mb-4"><img src="images/yu.png" alt=""></h1>

                        <p class="text-center mt-0 text-lg opacity-90 text-black italic">
                            Deja inscrit? connectez vous et continuez votre reservation
                        </p>

                    </div>

                    <!-- FORMULAIRE -->
                    <div class="w-full md:w-1/2 p-10">

                        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">
                            Créer un compte
                        </h2>

                        <form class="space-y-5" action="{{ route('inscription') }}" method="post">
                            @csrf

                            <!-- NOM + PRENOM -->
                            <div class="grid grid-cols-2 gap-4">

                                <!-- NOM -->
                                <div class="relative">
                                    <span class="absolute left-4 top-3 text-gray-400">👤</span>
                                    <input name="nom" type="text" placeholder="Nom"
                                        class="w-full pl-12 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">


                                    @error('nom')
                                        <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                                    @enderror
                                </div>


                                <!-- PRENOM -->
                                <div class="relative">
                                    <span class="absolute left-4 top-3 text-gray-400">👤</span>
                                    <input name="prenom" type="text" placeholder="Prénom" required
                                        class="w-full pl-12 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                                </div>
                                @error('prenom')
                                    <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                                @enderror

                            </div>

                            <!-- EMAIL -->
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-400">✉️</span>
                                <input name="email" type="email" placeholder="Adresse email" required
                                    class="w-full pl-12 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            </div>
                            @error('email')
                                <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                            @enderror

                            <!-- PASSWORD -->
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-400">🔒</span>
                                <input name="password" type="password" placeholder="Mot de passe" required
                                    class="w-full pl-12 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            </div>
                            @error('password')
                                <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                            @enderror

                            <!-- CONFIRM PASSWORD -->
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-400">🔑</span>
                                <input name="password_confirmation" type="password" placeholder="Confirmer mot de passe"
                                    required
                                    class="  w-full pl-12 pr-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            </div>
                            @error('confirm_password')
                                <div class="text-red-500 text-sm font-bold"> {{ $message }} </div>
                            @enderror

                            <!-- CHECK -->
                            <div class="flex items-center text-sm text-gray-600">
                                <input type="checkbox" class="mr-2 accent-blue-600">
                                <span>J'accepte les conditions d'utilisation</span>
                            </div>

                            <!-- BUTTON -->
                            <button type="submit"
                                class="bg-blue-500 px-4 text-white text-bold py-3 rounded-xl font-semibold shadow-md hover:shadow-xl hover:scale-[1.02] transition duration-200">
                                S'inscrire
                            </button>

                        </form>


                        <!-- LOGIN -->
                        <p class=" pt-4 text-center text-sm text-gray-500">
                            Déjà un compte ?
                            <a href="{{ route('connexion') }}" class="text-blue-600 font-semibold hover:underline">
                                Se connecter
                            </a>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </html>
     <script src="https://cdn.tailwindcss.com"></script>
