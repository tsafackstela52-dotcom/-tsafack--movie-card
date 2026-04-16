@extends('busbooking.base')
@section('contenu')
    <section class="min-h-screen bg-gradient-to-br from-blue-100 via-white to-indigo-100 py-16 px-4">

        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 mt-15">

            <!-- INFOS CONTACT -->
            <div class="bg-white rounded-3xl shadow-xl p-8 space-y-6">

                <h2 class="text-3xl font-bold text-gray-800">
                    Contactez-nous
                </h2>

                <p class="text-gray-600">
                    Une question ? Un problème ? Notre équipe est disponible pour vous aider à tout moment.
                </p>

                <!-- EMAIL -->
                <div class="flex items-center gap-4">
                    <div class="bg-blue-100 p-3 rounded-full">
                        📧
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-semibold text-gray-800">support@busbooking.com</p>
                    </div>
                </div>

                <!-- TELEPHONE -->
                <div class="flex items-center gap-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        📞
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Téléphone</p>
                        <p class="font-semibold text-gray-800">+237 6 99 99 99 99</p>
                    </div>
                </div>

                <!-- LOCALISATION -->
                <div class="flex items-center gap-4">
                    <div class="bg-purple-100 p-3 rounded-full">
                        📍
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Adresse</p>
                        <p class="font-semibold text-gray-800">Yaoundé, Cameroun</p>
                    </div>
                </div>

            </div>

            <!-- FORMULAIRE -->
            <div class="bg-white rounded-3xl shadow-xl p-8">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Envoyer un message
                </h2>

                <form action="#" method="POST" class="space-y-5">
                    @csrf

                    <!-- NOM -->
                    <div>
                        <label class="text-sm text-gray-500">Nom</label>
                        <input type="text" name="nom"
                            class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Votre nom">
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="text-sm text-gray-500">Email</label>
                        <input type="email" name="email"
                            class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Votre email">
                    </div>

                    <!-- MESSAGE -->
                    <div>
                        <label class="text-sm text-gray-500">Message</label>
                        <textarea name="message" rows="4"
                            class="w-full mt-1 p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Votre message..."></textarea>
                    </div>

                    <!-- BOUTON -->
                    <button
                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-xl font-semibold hover:scale-[1.02] transition duration-300 shadow-md">
                        Envoyer le message 🚀
                    </button>

                </form>

            </div>

        </div>

    </section>
@endsection
