<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>


<body class="bg-blue-100">

    <header class="bg-blue-100 absolute top-0 w-full mb-0">

        <nav class=" border-gray-200 py-2.5   ">
            <div class="flex flex-wrap items-center justify-between max-w-screen-xl px-4 mx-auto">
                <a href="#" class="flex items-center">
                    <img src="images/bonjour.png" alt="" class="w-30">

                </a>
                <div class="flex items-center lg:order-2">
                    <div class="hidden mt-2 mr-4 sm:inline-block">
                        <span></span>
                    </div>

                    <div class="">
                        @auth
                            <h2 class="text-xl font-semibold text-gray-800">
                                Bienvenue,
                                <span class="text-blue-600 font-bold">
                                    {{ auth()->user()->nom }}
                                </span> 👋
                            </h2>
                        @endauth

                    </div>
                    <!-- NAVBAR DROITE -->
                    <div class="flex items-center gap-4">

                        @auth
                            <!-- MON COMPTE -->
                            <a href="{{ route('profile') }}"
                                class="bg-blue-50 text-blue-600 px-4 py-2 rounded-xl font-medium hover:bg-blue-200 transition">
                                Mon compte
                            </a>

                            <!-- LOGOUT -->
                            <form action="{{ route('deconnexion') }}" method="POST">
                                @csrf
                                <button class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600 transition">
                                    Déconnexion
                                </button>
                            </form>
                        @endauth

                        @guest
                            <a href="{{ route('connexion') }}"
                                class=" text-white bg-purple-700 hover:bg-purple-800 focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-4 lg:px-5 py-2 lg:py-2.5 sm:mr-2 lg:mr-0 dark:bg-purple-600 dark:hover:bg-purple-700 focus:outline-none dark:focus:ring-purple-800 text-gray-600 hover:text-blue-600">
                                Connexion
                            </a>

                            <a href="{{ route('inscription') }}"
                                class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
                                Inscription
                            </a>
                        @endguest

                    </div>

                </div>
                <div class="items-center justify-between w-full lg:flex lg:w-auto lg:order-1" id="mobile-menu-2">
                    <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                        <li>
                            <a href="{{ route('accueil') }}"
                                class="block py-2 pl-3 pr-4 text-gray-700 border-b border-gray-100 hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-purple-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Accueil</a>
                        </li>

                        <li>
                            <a href="{{ route('propos') }}"
                                class="block py-2 pl-3 pr-4 text-gray-700 border-b border-gray-100 hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-purple-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">
                                A propos</a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}"
                                class="block py-2 pl-3 pr-4 text-gray-700 border-b border-gray-100 hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-purple-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">
                                Contacts
                            </a>
                        </li>


                        @auth

                            <li>
                                <a href="{{ route('formulaire') }}"
                                    class="block py-2 pl-3 pr-4 text-gray-700 border-b border-gray-100 hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-purple-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Rechercher
                                    un trajet</a>
                            </li>
                            <li>
                                <a href="{{ route('reservations.index') }}"
                                    class="block py-2 pl-3 pr-4 text-gray-700 border-b border-gray-100 hover:bg-gray-50 lg:hover:bg-transparent lg:border-0 lg:hover:text-purple-700 lg:p-0 dark:text-gray-400 lg:dark:hover:text-white dark:hover:bg-gray-700 dark:hover:text-white lg:dark:hover:bg-transparent dark:border-gray-700">Mes
                                    reservations
                                </a>
                            </li>

                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    @yield('contenu')
    {{-- footer moderne --}}
    <div class="bg-blue-100 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">

            <!-- Logo et description -->
            <div class="md:col-span-1 flex flex-col items-start">
                <a href="/" aria-label="Go home" title="Company" class="inline-flex items-center mb-4">
                    <img src="images/bonjour.png" class="w-32" alt="Company Logo">
                </a>
                <p class="text-gray-700 text-sm">
                    Réservez vos trajets de bus facilement, consultez vos réservations et voyagez en toute sécurité.
                </p>
            </div>

            <!-- Liens utiles -->
            <div class="flex flex-col">
                <h3 class="text-gray-900 font-semibold mb-3">Liens utiles</h3>
                <ul class="space-y-2">
                    <li class="flex items-center gap-2 hover:text-blue-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M10 2L2 10h3v6h4v-4h2v4h4v-6h3L10 2z" />
                        </svg>
                        <a href="{{route('accueil')}}" class="text-gray-700">Accueil</a>
                    </li>
                    <li class="flex items-center gap-2 hover:text-blue-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M13 7H7v6h6V7z" />
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13H9v6h2V5z"
                                clip-rule="evenodd" />
                        </svg>
                        <a href="{{route('propos')}}" class="text-gray-700">À propos</a>
                    </li>
                    <li class="flex items-center gap-2 hover:text-blue-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M2.003 5.884l8 4.8a1 1 0 001.004 0l8-4.8A1 1 0 0018 5H2a1 1 0 00.003.884z" />
                            <path d="M18 8.118l-8 4.8-8-4.8V14a1 1 0 001 1h14a1 1 0 001-1V8.118z" />
                        </svg>
                        <a href="{{route('contact')}}" class="text-gray-700">Contact</a>
                    </li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="flex flex-col">
                <h3 class="text-gray-900 font-semibold mb-3">Contact</h3>
                <p class="text-gray-700 text-sm mb-2">Téléphone: <a href="tel:+237650123456"
                        class="text-blue-600 hover:text-blue-800">+237 650 123 456</a></p>
                <p class="text-gray-700 text-sm mb-2">Email: <a href="mailto:support@busbooking.cm"
                        class="text-blue-600 hover:text-blue-800">support@busbooking.cm</a></p>
                <p class="text-gray-700 text-sm">Adresse: 12 Avenue du Voyageur, Yaoundé</p>
            </div>

            <!-- Réseaux sociaux -->
            <div class="flex flex-col">
                <h3 class="text-gray-900 font-semibold mb-3">Suivez-nous</h3>
                <div class="flex items-center gap-4 mb-4">
                    <a href="https://twitter.com" target="_blank" class="text-gray-500 hover:text-blue-400 transition">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6">
                            <path d="M24,4.6c-0.9,0.4-1.8,0.7-2.8,0.8c1-0.6,1.8-1.6,2.2-2.7c-1,0.6-2,1-3.1,1.2c-0.9-1-2.2-1.6-3.6-1.6
                        c-2.7,0-4.9,2.2-4.9,4.9c0,0.4,0,0.8,0.1,1.1C7.7,8.1,4.1,6.1,1.7,3.1C1.2,3.9,1,4.7,1,5.6c0,1.7,0.9,3.2,2.2,4.1
                        C2.4,9.7,1.6,9.5,1,9.1c0,0,0,0,0,0.1c0,2.4,1.7,4.4,3.9,4.8c-0.4,0.1-0.8,0.2-1.3,0.2c-0.3,0-0.6,0-0.9-0.1
                        c0.6,2,2.4,3.4,4.6,3.4c-1.7,1.3-3.8,2.1-6.1,2.1c-0.4,0-0.8,0-1.2-0.1c2.2,1.4,4.8,2.2,7.5,2.2c9.1,0,14-7.5,14-14
                        c0-0.2,0-0.4,0-0.6C22.5,6.4,23.3,5.5,24,4.6z" />
                        </svg>
                    </a>
                    <a href="https://instagram.com" target="_blank"
                        class="text-gray-500 hover:text-pink-500 transition">
                        <svg viewBox="0 0 30 30" fill="currentColor" class="h-6 w-6">
                            <circle cx="15" cy="15" r="4"></circle>
                            <path d="M19.999,3h-10C6.14,3,3,6.141,3,10.001v10C3,23.86,6.141,27,10.001,27h10C23.86,27,27,23.859,27,19.999v-10
                        C27,6.14,23.859,3,19.999,3z M15,21c-3.309,0-6-2.691-6-6s2.691-6,6-6s6,2.691,6,6S18.309,21,15,21z M22,9
                        c-0.552,0-1-0.448-1-1c0-0.552,0.448-1,1-1s1,0.448,1,1C23,8.552,22.552,9,22,9z" />
                        </svg>
                    </a>
                    <a href="https://facebook.com" target="_blank"
                        class="text-gray-500 hover:text-blue-700 transition">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6">
                            <path d="M22,0H2C0.895,0,0,0.895,0,2v20c0,1.105,0.895,2,2,2h11v-9h-3v-4h3V8.413
                        c0-3.1,1.893-4.788,4.659-4.788c1.325,0,2.463,0.099,2.795,0.143v3.24l-1.918,0.001
                        c-1.504,0-1.795,0.715-1.795,1.763V11h4.44l-1,4h-3.44v9H22c1.105,0,2-0.895,2-2V2
                        C24,0.895,23.105,0,22,0z" />
                        </svg>
                    </a>
                </div>
                <p class="text-gray-600 text-sm">© 2026 BusBooking. Tous droits réservés.</p>
            </div>

        </div>
    </div>

</body>

</html>
