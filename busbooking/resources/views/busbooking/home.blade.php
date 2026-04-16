@extends('busbooking.base')
@section('title', "page d'accueil")
@section('contenu')
    {{-- BAR DE NAVIGATION  --}}
{{-- HERO SECTION --}}
      <section class="bg-blue-100 min-h-screen flex items-center">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full grid lg:grid-cols-2 gap-10 items-center">

        <!-- Texte + Bouton -->
        <div class="space-y-6">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-[Tangerine] text-gray-900">
                Voyagez sereinement,
                <span class="block text-indigo-600 mt-2 font-[Tangerine]">Réservez votre billet en quelques clics.</span>
            </h1>
            <p class="text-gray-600 sm:text-lg md:text-xl font-[Oswald] max-w-xl">
                Planifiez votre voyage en toute simplicité en effectuant votre réservation en ligne rapidement.
            </p>

            <!-- Bouton Réserver -->
            <a href="{{ route('reservation.create') }}"
                class="inline-flex items-center px-8 py-4 md:py-5 md:px-10 font-semibold text-lg rounded-3xl bg-indigo-600 text-white hover:bg-indigo-500 transition-shadow shadow-lg">
                Réserver maintenant
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-2" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </a>
        </div>

        <!-- Image -->
        <div class="flex justify-center lg:justify-end">
            <img src="{{ asset('images/Untitled.jpg') }}"
                 alt="Voyage Image"
                 class="w-full h-auto max-w-xl rounded-xl shadow-md object-cover lg:max-w-2xl">
        </div>

    </div>
</section>

        <section class="min-h-screen bg-blue-100 via-white to-blue-200 flex items-center justify-center px-4">

    <div class="max-w-7xl w-full grid lg:grid-cols-2 gap-10 items-center">

        <!-- 🔵 TON TEXTE (CONSERVÉ) -->
        <div class="text-gray-700 space-y-6 text-center lg:text-left">

            <h1 class="text-4xl font-bold font-[cinzel] underline text-blue-900">
                TROUVEZ VOTRE TRAJET IDEAL
            </h1>

            <h3 class="text-3xl font-semibold font-[forum]">
                Recherche rapide
            </h3>

            <p class="text-lg text-gray-600 leading-relaxed">
                Utilisez notre outil de recherche pour trouvez rapidement les trajets qui correspondent à
                vos besoins. Indiquez votre ville de départ, votre ville d'arrivée, l'heure
                et la date du voyage.
            </p>

        </div>

        <!-- 🧊 FORMULAIRE MODERNE -->
        <div class="relative">

            <div class="bg-white/70 backdrop-blur-xl shadow-2xl rounded-3xl p-8 border border-white/40">

                <h2 class="text-xl font-semibold mb-6 text-gray-800">
                    🔍 Recherche rapide
                </h2>

                <form action="{{ route('trajets-recherche') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- DEPART -->
                        <div>
                            <label class="text-sm text-gray-500">Ville de départ</label>
                            <select name="ville_depart"
                                class="w-full mt-1 p-3 rounded-xl bg-white border border-gray-200 focus:ring-2 focus:ring-blue-500">
                                <option value="">...</option>
                                <option value="Yaoundé">Yaoundé</option>
                                <option value="Douala">Douala</option>
                                <option value="Nord">Nord</option>
                                <option value="Ouest">Ouest</option>
                            </select>
                        </div>

                        <!-- ARRIVEE -->
                        <div>
                            <label class="text-sm text-gray-500">Ville d'arrivée</label>
                            <select name="ville_arrivée"
                                class="w-full mt-1 p-3 rounded-xl bg-white border border-gray-200 focus:ring-2 focus:ring-blue-500">
                                <option value="">...</option>
                                <option value="Yaoundé">Yaoundé</option>
                                <option value="Douala">Douala</option>
                                <option value="Nord">Nord</option>
                                <option value="Ouest">Ouest</option>
                            </select>
                        </div>

                        <!-- DATE -->
                        <div>
                            <label class="text-sm text-gray-500">Date de départ</label>
                            <input type="date" name="date_depart"
                                class="w-full mt-1 p-3 rounded-xl bg-white border border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>

                        <!-- HEURE -->
                        <div>
                            <label class="text-sm text-gray-500">Heure de départ</label>
                            <select name="heure_depart"
                                class="w-full mt-1 p-3 rounded-xl bg-white border border-gray-200 focus:ring-2 focus:ring-blue-500">
                                <option value="">...</option>
                                <option value="06:00:00">06h00</option>
                                <option value="12:00:00">12h00</option>
                                <option value="18:00:00">18h00</option>
                                <option value="23:00:00">23h00</option>
                            </select>
                        </div>

                        <!-- PLACES -->
                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-500">Nombre de places</label>
                            <input type="number" name="nombre_places" min="1" required
                                class="w-full mt-1 p-3 rounded-xl bg-white border border-gray-200 focus:ring-2 focus:ring-blue-500">
                        </div>

                    </div>

                    <!-- BUTTON -->
                    <button
                        class="mt-6 w-full py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-800 text-white font-semibold text-lg shadow-lg hover:scale-105 transition">
                        Rechercher un trajet
                    </button>

                </form>
            </div>

            <!-- Effets décor -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-400 rounded-full blur-3xl opacity-30"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-blue-600 rounded-full blur-3xl opacity-30"></div>

        </div>

    </div>

</section>

{{-- COMMENT CA MARCHE --}}
<section class="bg-blue-100 py-16">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <!-- TITRE -->
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-12">
            🚀 Comment ça marche ?
        </h2>

        <!-- GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 place-items-center">
            <!-- ETAPE 1 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition w-full max-w-xs">
                <div class="text-blue-600 text-4xl mb-4">🔍</div>
                <h3 class="font-semibold text-lg mb-2">Rechercher un trajet</h3>
                <p class="text-gray-600 text-sm">
                    L'utilisateur indique la ville de départ, la ville d'arrivée, la date et l'heure pour trouver les trajets disponibles.
                </p>
            </div>

            <!-- ETAPE 2 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition w-full max-w-xs">
                <div class="text-blue-600 text-4xl mb-4">🧭</div>
                <h3 class="font-semibold text-lg mb-2">Choisir un trajet</h3>
                <p class="text-gray-600 text-sm">
                    Il consulte les informations du trajet proposé et sélectionne celui qui correspond à son voyage.
                </p>
            </div>

            <!-- ETAPE 3 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition w-full max-w-xs">
                <div class="text-blue-600 text-4xl mb-4">🎫</div>
                <h3 class="font-semibold text-lg mb-2">Réserver un billet</h3>
                <p class="text-gray-600 text-sm">
                    L'utilisateur remplit le formulaire de réservation et confirme sa réservation.
                </p>
            </div>

            <!-- ETAPE 4 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition w-full max-w-xs">
                <div class="text-blue-600 text-4xl mb-4">📄</div>
                <h3 class="font-semibold text-lg mb-2">Obtenir le billet</h3>
                <p class="text-gray-600 text-sm">
                    Une fois la réservation effectuée, l'utilisateur peut confirmer ou imprimer son billet.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- DESTINATIONS POPULAIRES --}}
<section class="bg-blue-100 py-16">

    <div class="max-w-5xl mx-auto px-6">

        <!-- TITRE -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800">
               Destinations et Trajets populaires
            </h1>
            <p class="text-gray-500 mt-2">
                Voyagez facilement entre les grandes villes
            </p>
        </div>

        <!-- LISTE -->
        <div class="space-y-6">

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-5 flex flex-col md:flex-row items-center justify-between gap-6">

                <!-- INFOS -->
                <div class="flex items-center gap-6 w-full">

                    <!-- TRAJET -->
                    <div class="flex items-center gap-4 flex-1">

                        <div class="text-center">
                            <p class="text-lg font-bold text-gray-800">Yaoundé</p>
                            <span class="text-xs text-gray-400">Départ</span>
                        </div>

                        <div class="flex-1 flex items-center">
                            <div class="w-full border-t-2 border-dashed border-gray-300 relative">
                                <span class="absolute -top-2 left-1/2 -translate-x-1/2 text-gray-400">🚌</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="text-lg font-bold text-gray-800">Douala</p>
                            <span class="text-xs text-gray-400">Arrivée</span>
                        </div>

                    </div>

                    <!-- HEURE -->
                    <div class="text-center">
                        <p class="text-sm text-gray-400">Heure</p>
                        <p class="font-semibold text-gray-700">06h00</p>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="{{route('formulaire')}}"
                   class="bg-red-600 text-white px-6 py-2 rounded-full hover:bg-black transition whitespace-nowrap">
                    Réserver
                </a>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-5 flex flex-col md:flex-row items-center justify-between gap-6">

                <div class="flex items-center gap-6 w-full">

                    <div class="flex items-center gap-4 flex-1">

                        <div class="text-center">
                            <p class="text-lg font-bold text-gray-800">Yaoundé</p>
                            <span class="text-xs text-gray-400">Départ</span>
                        </div>

                        <div class="flex-1 flex items-center">
                            <div class="w-full border-t-2 border-dashed border-gray-300 relative">
                                <span class="absolute -top-2 left-1/2 -translate-x-1/2">🚌</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="text-lg font-bold text-gray-800">Ouest</p>
                            <span class="text-xs text-gray-400">Arrivée</span>
                        </div>

                    </div>

                    <div class="text-center">
                        <p class="text-sm text-gray-400">Heure</p>
                        <p class="font-semibold text-gray-700">13h30</p>
                    </div>

                </div>

                <a href="{{route('formulaire')}}"
                   class="bg-red-600 text-white px-6 py-2 rounded-full hover:bg-black transition">
                    Réserver
                </a>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-5 flex flex-col md:flex-row items-center justify-between gap-6">

                <div class="flex items-center gap-6 w-full">

                    <div class="flex items-center gap-4 flex-1">

                        <div class="text-center">
                            <p class="text-lg font-bold text-gray-800">Douala</p>
                            <span class="text-xs text-gray-400">Départ</span>
                        </div>

                        <div class="flex-1 flex items-center">
                            <div class="w-full border-t-2 border-dashed border-gray-300 relative">
                                <span class="absolute -top-2 left-1/2 -translate-x-1/2">🚌</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="text-lg font-bold text-gray-800">Yaoundé</p>
                            <span class="text-xs text-gray-400">Arrivée</span>
                        </div>

                    </div>

                    <div class="text-center">
                        <p class="text-sm text-gray-400">Heure</p>
                        <p class="font-semibold text-gray-700">18h00</p>
                    </div>

                </div>

                <a href="{{route('formulaire')}}"
                   class="bg-red-600 text-white px-6 py-2 rounded-full hover:bg-black transition">
                    Réserver
                </a>

            </div>

        </div>

    </div>

</section>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<section class="pb-16 bg-blue-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h4 class="text-3xl md:text-4xl font-bold uppercase text-teal-600 mb-12 tracking-wide">
            Nous avons quelques fans
        </h4>

        <div class="grid gap-8 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3">

            <!-- Avis 1 -->
            <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <img class="w-16 h-16 rounded-full border-4 border-gray-800 object-cover"
                         src="https://randomuser.me/api/portraits/men/45.jpg" alt="Kenfack Ange">
                    <div class="flex-1 text-left">
                        <h6 class="text-lg font-semibold text-gray-800">Kenfack Ange</h6>
                        <p class="text-sm text-gray-500">Influenceur</p>
                        <div class="flex mt-1">
                            <!-- 5 étoiles -->
                            <span class="text-yellow-400">★★★★★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Service rapide et très simple à utiliser. J'ai pu réserver mon billet en quelques minutes. Je recommande vivement cette plateforme.
                </p>
            </div>

            <!-- Avis 2 -->
            <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <img class="w-16 h-16 rounded-full border-4 border-gray-800 object-cover"
                         src="https://randomuser.me/api/portraits/women/25.jpg" alt="Ndzié Arlette">
                    <div class="flex-1 text-left">
                        <h6 class="text-lg font-semibold text-gray-800">Ndzié Arlette</h6>
                        <p class="text-sm text-gray-500">Étudiante</p>
                        <div class="flex mt-1">
                            <span class="text-yellow-400">★★★★☆</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Une expérience très agréable du début à la fin. Les informations sont claires et faciles à comprendre. Je n'ai rencontré aucun problème.
                </p>
            </div>

            <!-- Avis 3 -->
            <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <img class="w-16 h-16 rounded-full border-4 border-gray-800 object-cover"
                         src="https://randomuser.me/api/portraits/men/33.jpg" alt="Mbarga Junior">
                    <div class="flex-1 text-left">
                        <h6 class="text-lg font-semibold text-gray-800">Mbarga Junior</h6>
                        <p class="text-sm text-gray-500">Informaticien</p>
                        <div class="flex mt-1">
                            <span class="text-yellow-400">★★★★★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Réservation facile et accessible à tout moment. Le site est fluide et bien organisé. Très satisfait du service proposé.
                </p>
            </div>

            <!-- Avis 4 -->
            <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <img class="w-16 h-16 rounded-full border-4 border-gray-800 object-cover"
                         src="https://randomuser.me/api/portraits/men/50.jpg" alt="Fonkoua Didier">
                    <div class="flex-1 text-left">
                        <h6 class="text-lg font-semibold text-gray-800">Fonkoua Didier</h6>
                        <p class="text-sm text-gray-500">Chauffeur</p>
                        <div class="flex mt-1">
                            <span class="text-yellow-400">★★★★☆</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">
                    J'ai apprécié la rapidité du processus. Tout se fait en quelques clics seulement. Une solution très pratique pour voyager.
                </p>
            </div>

            <!-- Avis 5 -->
            <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <img class="w-16 h-16 rounded-full border-4 border-gray-800 object-cover"
                         src="https://randomuser.me/api/portraits/men/55.jpg" alt="Tchoumi Serge">
                    <div class="flex-1 text-left">
                        <h6 class="text-lg font-semibold text-gray-800">Tchoumi Serge</h6>
                        <p class="text-sm text-gray-500">Enseignant</p>
                        <div class="flex mt-1">
                            <span class="text-yellow-400">★★★★★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Le site est très facile à utiliser. J'ai trouvé mon trajet rapidement. Très bonne expérience globale.
                </p>
            </div>

            <!-- Avis 6 -->
            <div class="bg-white rounded-3xl shadow-lg p-6 hover:shadow-2xl transition transform hover:-translate-y-1">
                <div class="flex items-center gap-4 mb-4">
                    <img class="w-16 h-16 rounded-full border-4 border-gray-800 object-cover"
                         src="https://randomuser.me/api/portraits/women/35.jpg" alt="Ndzié Marie">
                    <div class="flex-1 text-left">
                        <h6 class="text-lg font-semibold text-gray-800">Ndzié Marie</h6>
                        <p class="text-sm text-gray-500">Commerçante</p>
                        <div class="flex mt-1">
                            <span class="text-yellow-400">★★★★★</span>
                        </div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">
                    Une plateforme pratique et efficace. Tout est clair dès le départ. Je vais encore utiliser ce site. Rien à redire, tout est parfait.
                </p>
            </div>

        </div>
    </div>
</section>

<section class="bg-blue-100 py-16">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-12">
            LES QUESTIONS LES PLUS FRÉQUENTES
        </h2>

        <div class="space-y-4">

            <!-- Question 1 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <button class="faq-btn flex justify-between items-center w-full p-5 text-left text-gray-800 font-semibold focus:outline-none transition hover:bg-gray-50">
                    <span>Comment réserver un billet ?</span>
                    <svg class="w-6 h-6 text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-answer max-h-0 overflow-hidden px-5 text-gray-700 text-sm transition-all duration-300">
                    <p class="py-4">
                        Pour réserver un billet, il suffit d'indiquer votre ville de départ, votre destination, puis la date du voyage, choisir le trajet qui vous convient et confirmer votre réservation.
                    </p>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <button class="faq-btn flex justify-between items-center w-full p-5 text-left text-gray-800 font-semibold focus:outline-none transition hover:bg-gray-50">
                    <span>Dois-je créer un compte pour effectuer une réservation ?</span>
                    <svg class="w-6 h-6 text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-answer max-h-0 overflow-hidden px-5 text-gray-700 text-sm transition-all duration-300">
                    <p class="py-4">
                        Oui, la création d'un compte permet de gérer facilement vos réservations, consulter vos billets et accéder plus rapidement aux services du site.
                    </p>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <button class="faq-btn flex justify-between items-center w-full p-5 text-left text-gray-800 font-semibold focus:outline-none transition hover:bg-gray-50">
                    <span>Puis-je imprimer un billet après la réservation ?</span>
                    <svg class="w-6 h-6 text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-answer max-h-0 overflow-hidden px-5 text-gray-700 text-sm transition-all duration-300">
                    <p class="py-4">
                        Oui, une fois la réservation terminée, vous pouvez imprimer votre billet directement depuis votre compte.
                    </p>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <button class="faq-btn flex justify-between items-center w-full p-5 text-left text-gray-800 font-semibold focus:outline-none transition hover:bg-gray-50">
                    <span>Comment consulter mes réservations ?</span>
                    <svg class="w-6 h-6 text-gray-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-answer max-h-0 overflow-hidden px-5 text-gray-700 text-sm transition-all duration-300">
                    <p class="py-4">
                        Toutes vos réservations sont disponibles dans votre espace utilisateur où vous pouvez voir les détails de vos trajets et billets.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.faq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const answer = btn.nextElementSibling;
            const icon = btn.querySelector('svg');

            if(answer.style.maxHeight && answer.style.maxHeight !== "0px"){
                answer.style.maxHeight = "0px";
                icon.style.transform = "rotate(0deg)";
            } else {
                // fermer tous les autres
                document.querySelectorAll('.faq-answer').forEach(a => a.style.maxHeight = "0px");
                document.querySelectorAll('.faq-btn svg').forEach(i => i.style.transform = "rotate(0deg)");

                answer.style.maxHeight = answer.scrollHeight + "px";
                icon.style.transform = "rotate(180deg)";
            }
        });
    });
</script>
