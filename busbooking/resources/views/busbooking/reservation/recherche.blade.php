@extends('busbooking.base')
@section('contenu')

    <div class=" pt-25 min-h-screen bg-blue-100 flex items-center justify-center px-4">

        <form action="{{ route('trajets-recherche') }}" method="GET"
            class="bg-white/90 backdrop-blur-xl shadow-2xl rounded-3xl p-8 w-full max-w-4xl">
            {{-- @csrf --}}

            <div class="flex justify-center">
                <img src="images/yu.png" class="w-20 pb-7" alt="">
                <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">
                    Rechercher et planifier votre voyage
                </h1>
            </div>

            <div class="grid md:grid-cols-2 gap-6">





                <!-- DEPART -->
                <div>
                    <label class="text-sm text-gray-500">Ville de départ</label>
                    <select name="ville_depart"
                        class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Choisir</option>
                        <option value="Yaoundé">Yaoundé</option>
                        <option value="Douala">Douala</option>
                        <option value="Nord">Nord</option>
                        <option value="Ouest">Ouest</option>
                    </select>
                </div>

                <!-- ARRIVEE -->
                <div>
                    <label class="text-sm text-gray-500">Ville d’arrivée</label>
                    <select name="ville_arrivée"
                        class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Choisir</option>
                        <option value="Yaoundé">Yaoundé</option>
                        <option value="Douala">Douala</option>
                        <option value="Nord">Nord</option>
                        <option value="Ouest">Ouest</option>
                    </select>
                </div>

                <!-- DATE -->
                <div>
                    <label class="text-sm text-gray-500">Date</label>
                    <input type="date" name="date_depart"
                        class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- PLACES -->
                <div>
                    <label class="text-sm text-gray-500">Nombre de places</label>
                    <input type="number" name="nombre_places" min="1" value="1"
                        class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- HEURE -->
                <div class="md:col-span-2">
                    <label class="text-sm text-gray-500">Heure de départ</label>
                    <select name="heure_depart"
                        class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Choisir</option>
                        <option value="06:00:00">06:00:00</option>
                        <option value="12:00:00">12:00:00</option>
                        <option value="18:00:00">18:00:00</option>
                        <option value="23:00:00">23:00:00</option>
                    </select>
                </div>

            </div>

            <!-- BUTTON -->
            <div class="mt-8">
                <button
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 rounded-xl font-semibold text-lg hover:scale-[1.02] transition duration-300 shadow-lg">
                    🔍 Rechercher
                </button>
            </div>

        </form>

    </div>
     <script src="https://unpkg.com/flowbite@1.4.1/dist/flowbite.js"></script>

