@extends('busbooking.base')
@section('title', 'page de reservation')

<div class="min-h-screen pt-30 bg-blu flex items-center justify-center py-16 px-4">

    <div class="flex flex-col lg:flex-row lg:space-x-16 w-full max-w-6xl bg-white  rounded-3xl shadow-lg overflow-hidden">

        <!-- Image section -->
        <div class="lg:w-1/2 pt-7 w-full h-[700px]">
            <img src="images/yu.png" alt="Bus" class=" pt-40 w-400 object-cover">
        </div>

        <!-- Form section -->
        <div class="lg:w-1/2 w-full p-10 flex items-center justify-center">
            <form action="{{ route('trajets-recherche') }}" method="GET" class="w-full max-w-md">

                <h1 class="text-3xl sm:text-4xl font-bold text-center text-blue-500 mb-8">
                    Trouvez votre trajet
                </h1>

                <!-- Ville de départ -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Ville de départ :</label>
                    <select name="ville_depart"
                        class="w-full py-3 px-4 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                        <option value="">...</option>
                        <option value="Yaoundé">Yaoundé</option>
                        <option value="Douala">Douala</option>
                        <option value="Nord">Nord</option>
                        <option value="Ouest">Ouest</option>
                    </select>
                    @error('ville_depart') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Ville d'arrivée -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Ville d'arrivée :</label>
                    <select name="ville_arrivée"
                        class="w-full py-3 px-4 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                        <option value="">...</option>
                        <option value="Yaoundé">Yaoundé</option>
                        <option value="Douala">Douala</option>
                        <option value="Nord">Nord</option>
                        <option value="Ouest">Ouest</option>
                    </select>
                    @error('ville_arrivée') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Date de départ -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Date :</label>
                        <input type="date" name="date_depart"
                            class="w-full py-3 px-4 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('date_depart') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nombre de places -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Nombre de places :</label>
                        <input type="number" name="nombre_places" min="1"
                            class="w-full py-3 px-4 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                        @error('nombre_places') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Heure de départ -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Heure de départ :</label>
                    <select name="heure_depart"
                        class="w-full py-3 px-4 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-400 outline-none">
                        <option value="">...</option>
                        <option value="06:00:00">06h00</option>
                        <option value="12:00:00">12h00</option>
                        <option value="18:00:00">18h00</option>
                        <option value="23:00:00">23h00</option>
                    </select>
                    @error('heure_depart') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit"
                        class="w-full bg-blue-500 text-white py-3 px-6 rounded-2xl font-semibold hover:bg-blue-600 transition">
                        Rechercher
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

