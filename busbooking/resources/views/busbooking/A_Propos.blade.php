@extends('busbooking.base')
@section('contenu', 'A propos')


    <!-- HERO -->
    <section class=" bg-blue-100 text-white  pt-30">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                À propos de notre plateforme
            </h1>
            <p class="text-lg md:text-xl text-black max-w-2xl mx-auto">
                Nous facilitons vos déplacements en vous permettant de réserver vos billets de bus
                rapidement, simplement et en toute sécurité.
            </p>
        </div>
    </section>

    <!-- IMAGE + TEXTE -->
    <section class="py-16">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

            <!-- IMAGE -->
            <div>
                <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957" class="rounded-3xl shadow-lg"
                    alt="Bus">
            </div>

            <!-- TEXTE -->
            <div class="bg-blue-100">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">
                    Notre mission
                </h2>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Notre objectif est de rendre le transport interurbain plus accessible,
                    moderne et fiable. Grâce à notre plateforme, vous pouvez consulter,
                    comparer et réserver vos trajets en quelques clics.
                </p>

                <p class="text-gray-600 leading-relaxed">
                    Que vous voyagiez pour le travail ou pour le plaisir, nous vous accompagnons
                    à chaque étape de votre voyage.
                </p>
            </div>

        </div>
    </section>

    <!-- AVANTAGES -->
    <section class="py-16 bg-blue-100">
        <div class="max-w-6xl mx-auto px-6 text-center">

            <h2 class="text-3xl font-bold text-gray-800 mb-12">
                Pourquoi nous choisir ?
            </h2>

            <div class="grid md:grid-cols-3 gap-8">

                <!-- CARD 1 -->
                <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-xl transition">
                    <div class="text-blue-600 text-4xl mb-4">🚀</div>
                    <h3 class="font-semibold text-xl mb-2">Rapide</h3>
                    <p class="text-gray-600">
                        Réservez vos billets en quelques secondes sans complications.
                    </p>
                </div>

                <!-- CARD 2 -->
                <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-xl transition">
                    <div class="text-blue-600 text-4xl mb-4">🔒</div>
                    <h3 class="font-semibold text-xl mb-2">Sécurisé</h3>
                    <p class="text-gray-600">
                        Vos informations sont protégées et vos réservations fiables.
                    </p>
                </div>

                <!-- CARD 3 -->
                <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-xl transition">
                    <div class="text-blue-600 text-4xl mb-4">🌍</div>
                    <h3 class="font-semibold text-xl mb-2">Accessible</h3>
                    <p class="text-gray-600">
                        Trouvez facilement des trajets dans plusieurs villes.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="py-16 bg-blue-500 text-white">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-8 text-center">

            <div>
                <h3 class="text-4xl font-bold">+50</h3>
                <p class="text-blue-100 mt-2">Trajets disponibles</p>
            </div>

            <div>
                <h3 class="text-4xl font-bold">+1000</h3>
                <p class="text-blue-100 mt-2">Utilisateurs satisfaits</p>
            </div>

            <div>
                <h3 class="text-4xl font-bold">24/7</h3>
                <p class="text-blue-100 mt-2">Support client</p>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-blue-100 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">
            Prêt à voyager ?
        </h2>

        <p class="text-gray-600 mb-8">
            Réservez votre billet dès maintenant et profitez d’un voyage confortable.
        </p>

        <a href="{{ route('formulaire') }}"
            class="bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-700 transition">
            🔍 Rechercher un trajet
        </a>
    </section>

</div>

