<x-layouts.app>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Conteneur principal: Style sombre, coins arrondis, ombre stylisée --}}
            <div class="bg-gray-900/90 backdrop-blur-sm shadow-2xl shadow-indigo-500/10 sm:rounded-xl border border-gray-700 overflow-hidden">

                {{-- Carte du Profil (Contenu) --}}
                <div class="p-6 sm:p-10 bg-gray-900/50 border-b border-gray-700">

                    {{-- En-tête du Profil --}}
                    <div class="flex items-center space-x-4 border-b border-indigo-700/50 pb-6 mb-6">

                        {{-- BLOC AVATAR D'AFFICHAGE (CORRIGÉ) --}}
                        <div class="w-16 h-16 rounded-full flex items-center justify-center border-4 border-indigo-500 shadow-xl shadow-indigo-500/50 overflow-hidden flex-shrink-0">
                            @if (Auth::user()->profile_photo_path)
                                {{-- Si une image de profil est définie (on assume que profile_photo_url est un accesseur) --}}
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="Photo de profil de {{ Auth::user()->name }}" class="object-cover h-full w-full">
                            @else
                                {{-- Sinon, afficher la lettrine --}}
                                <div class="w-full h-full bg-indigo-600 flex items-center justify-center text-white text-2xl font-bold uppercase">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        {{-- FIN BLOC AVATAR D'AFFICHAGE --}}

                        <div>
                            <h1 class="text-3xl font-extrabold text-white">
                                {{ Auth::user()->name }}
                            </h1>
                            <p class="text-sm text-gray-400">Membre depuis <span class="text-indigo-400">{{ Auth::user()->created_at->isoFormat('LL') }}</span></p>
                        </div>
                    </div>

                    {{-- Détails du Compte --}}
                    <div class="space-y-6">

                        {{-- Nom et E-mail --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            {{-- Nom --}}
                            <div>
                                <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider">Nom complet</p>
                                <p class="mt-1 text-lg text-white p-3 bg-gray-800 rounded-lg border border-gray-700">
                                    {{ Auth::user()->name }}
                                </p>
                            </div>

                            {{-- E-mail --}}
                            <div>
                                <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider">Adresse E-mail</p>
                                <p class="mt-1 text-lg text-white p-3 bg-gray-800 rounded-lg border border-gray-700">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                        </div>

                        {{-- Date d'inscription --}}
                        <div>
                            <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider">Date d'inscription</p>
                            <p class="mt-1 text-lg text-white p-3 bg-gray-800 rounded-lg border border-gray-700">
                                {{ Auth::user()->created_at->isoFormat('dddd Do MMMM YYYY') }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Section Actions --}}
                <div class="p-6 sm:px-10 py-6 bg-gray-800 flex justify-end">
                    <a href="{{ route('profile.edit') }}"
                       class="px-6 py-2 border border-transparent text-base font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150 ease-in-out transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                        Modifier le Profil
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-layouts.app>
