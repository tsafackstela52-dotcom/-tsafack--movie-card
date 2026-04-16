@extends('busbooking.base')
@section('title', 'À propos - Notre Vision')

@section('contenu')

<div class="bg-blue-100 min-h-screen font-sans pb-20">

    <section class="pt-20 pb-10">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-indigo-600 rounded-[2.5rem] p-12 md:p-20 text-white relative overflow-hidden shadow-[10px_10px_0px_0px_rgba(30,58,138,1)] border-4 border-slate-900">
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-white/10 rounded-full"></div>

                <div class="relative z-10 max-w-3xl">
                    <span class="inline-block px-4 py-1 mb-6 text-xs font-bold tracking-widest uppercase bg-yellow-400 text-slate-900 rounded-full">
                        Notre Histoire
                    </span>
                    <h1 class="text-5xl md:text-7xl font-black mb-8 leading-[1.1]">
                        L'aventure sans la <span class="text-yellow-300">logistique</span>.
                    </h1>
                    <p class="text-xl text-indigo-100 leading-relaxed font-medium">
                        Nous avons supprimé les barrières entre vous et votre destination. Réservez, montez, voyagez. C'est aussi simple que ça.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-16 items-center">

            <div class="lg:col-span-5 relative">
                <div class="absolute inset-0 bg-white rounded-[3rem] translate-x-4 translate-y-4 border-2 border-slate-200"></div>
                <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957"
                     class="relative z-10 w-full h-[500px] object-cover rounded-[3rem] border-4 border-slate-900 shadow-xl"
                     alt="Transport Interurbain">
            </div>

            <div class="lg:col-span-7 space-y-8">
                <h2 class="text-4xl font-black text-slate-900 leading-tight">Pourquoi nous avons créé cette plateforme ?</h2>
                <div class="space-y-6 text-lg text-slate-700 leading-relaxed">
                    <p>
                        Le voyage ne devrait pas commencer par un stress au guichet. Nous avons constaté que des milliers de voyageurs perdaient du temps chaque jour simplement pour obtenir un ticket.
                    </p>
                    <div class="bg-white p-8 border-l-8 border-indigo-600 rounded-2xl shadow-sm italic font-medium text-slate-800">
                        "Notre mission est d'injecter la simplicité du numérique dans le monde du transport physique pour que chaque trajet soit une expérience fluide."
                    </div>
                    <p>
                        Aujourd'hui, nous collaborons avec les meilleures agences pour vous garantir non seulement une place, mais aussi la sérénité du départ à l'arrivée.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-6xl mx-auto px-6">

            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                    Nos engagements au quotidien
                </h2>
                <div class="w-20 h-1.5 bg-indigo-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="bg-white p-10 rounded-[2rem] border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Réservation Instantanée</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">
                        Oubliez les files d'attente. Notre système traite vos demandes en temps réel pour une confirmation immédiate de votre siège.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-[2rem] border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Paiement Sécurisé</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">
                        Nous utilisons les protocoles de sécurité les plus stricts pour garantir la protection de vos données et transactions.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-[2rem] border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Support Prioritaire</h3>
                    <p class="text-slate-600 leading-relaxed text-sm">
                        Une équipe dédiée vous accompagne à chaque étape du voyage pour répondre à toutes vos préoccupations.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="max-w-6xl mx-auto px-6">
            <div class="bg-slate-900 rounded-[3rem] p-12 grid md:grid-cols-3 gap-10 items-center border-4 border-slate-900 shadow-[12px_12px_0px_0px_rgba(250,204,21,1)]">
                <div class="text-center">
                    <p class="text-6xl font-black text-white mb-2">50+</p>
                    <p class="text-blue-300 uppercase font-bold text-sm tracking-widest">Trajets actifs</p>
                </div>
                <div class="text-center md:border-x border-slate-700 py-4">
                    <p class="text-6xl font-black text-yellow-400 mb-2">15k</p>
                    <p class="text-blue-300 uppercase font-bold text-sm tracking-widest">Voyageurs</p>
                </div>
                <div class="text-center">
                    <p class="text-6xl font-black text-white mb-2">99%</p>
                    <p class="text-blue-300 uppercase font-bold text-sm tracking-widest">Satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="bg-yellow-400 p-16 rounded-[4rem] shadow-[15px_15px_0px_0px_rgba(15,23,42,1)] border-4 border-slate-900">
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-8">
                    Prêt à prendre la route ?
                </h2>
                <a href="{{ route('formulaire') }}"
                   class="inline-block bg-slate-900 text-white px-12 py-5 rounded-2xl font-black text-xl hover:bg-indigo-600 transition-all active:scale-95 border-2 border-slate-900 uppercase tracking-wide">
                    Trouver mon bus
                </a>
            </div>
        </div>
    </section>

</div>

@endsection
