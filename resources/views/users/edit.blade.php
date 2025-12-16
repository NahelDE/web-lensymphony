<x-layouts.app title="Modifier le Profil - {{ Auth::user()->name }}">

    {{-- py-10 conservé pour l'espacement vertical --}}
    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Conteneur principal: Style sombre, coins arrondis, ombre stylisée --}}
            <div class="bg-gray-900/90 backdrop-blur-sm shadow-2xl shadow-indigo-500/10 sm:rounded-xl border border-gray-700 overflow-hidden">

                {{-- Contenu de la carte --}}
                <div class="p-6 sm:p-10 bg-gray-900/50 border-b border-gray-700">

                    <div class="text-center mb-10">
                        <h1 class="text-3xl font-extrabold text-white mb-2 leading-tight">
                            Modifier mes <span class="text-indigo-400">informations</span>
                        </h1>
                        <p class="text-sm text-gray-400">
                            Mettez à jour votre nom, prénom ou adresse e-mail.
                        </p>
                    </div>

                    {{-- Affichage général des erreurs de validation (Style sombre) --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                            <p class="font-bold mb-2">Erreur de validation :</p>
                            <ul class="list-disc ml-5 space-y-1 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-6">

                            {{-- BLOC CORRIGÉ : Image de Profil (Utilise 'avatar') --}}
                            <div class="pb-6 border-b border-gray-700/50">
                                <label for="profile_photo" class="block text-sm font-medium text-gray-300 mb-4">
                                    Photo de Profil
                                </label>

                                <div class="flex items-center space-x-6">

                                    {{-- Image/Lettrine Actuelle --}}
                                    <div class="w-16 h-16 rounded-full flex items-center justify-center border-4 border-indigo-500 shadow-xl shadow-indigo-500/50 overflow-hidden flex-shrink-0">
                                        @if (Auth::user()->avatar)
                                            {{-- VÉRIFICATION CORRIGÉE: Utilisation de 'avatar' pour le chemin --}}
                                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Photo de profil de {{ $user->name }}" class="object-cover h-full w-full">
                                        @else
                                            <div class="w-full h-full bg-indigo-600 flex items-center justify-center text-white text-2xl font-bold uppercase">
                                                {{ substr(Auth::user()->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Champ d'Upload --}}
                                    <div class="flex-grow">
                                        <input id="profile_photo" type="file" name="profile_photo"
                                               class="block w-full text-sm text-gray-500
                                                      file:mr-4 file:py-2 file:px-4
                                                      file:rounded-full file:border-0
                                                      file:text-sm file:font-semibold
                                                      file:bg-indigo-500 file:text-white
                                                      hover:file:bg-indigo-600
                                                      cursor-pointer" />
                                        @error('profile_photo') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    {{-- Bouton de Suppression (Afficher seulement si une image existe) --}}
                                    @if (Auth::user()->avatar)
                                        {{-- VÉRIFICATION CORRIGÉE: Utilisation de 'avatar' pour le chemin --}}
                                        <button type="submit" name="remove_photo" value="1"
                                                class="px-4 py-2 border border-red-600 text-sm font-medium rounded-full text-red-400 bg-gray-800 hover:bg-red-900/50 transition duration-150 ease-in-out flex-shrink-0">
                                            Supprimer
                                        </button>
                                    @endif
                                </div>
                            </div>
                            {{-- FIN DU BLOC CORRIGÉ --}}

                            {{-- Champ Prénom --}}
                            <div>
                                <label for="prenom" class="block text-sm font-medium text-gray-300 mb-1">Prénom</label>
                                <input id="prenom" type="text" name="prenom" value="{{ old('prenom', Auth::user()->prenom) }}" required autofocus autocomplete="given-name"
                                       class="w-full bg-gray-700/50 border rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('prenom') border-red-500 @enderror" />
                                @error('prenom') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Champ Nom --}}
                            <div>
                                <label for="nom" class="block text-sm font-medium text-gray-300 mb-1">Nom de famille</label>
                                <input id="nom" type="text" name="nom" value="{{ old('nom', Auth::user()->nom) }}" required autocomplete="family-name"
                                       class="w-full bg-gray-700/50 border rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('nom') border-red-500 @enderror" />
                                @error('nom') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
                            </div>


                            {{-- Champ E-mail --}}
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Adresse E-mail</label>
                                <input id="email" type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required autocomplete="username"
                                       class="w-full bg-gray-700/50 border rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Section Actions --}}
                        <div class="flex items-center justify-end mt-10 space-x-4">
                            {{-- Bouton Annuler (style sombre) --}}
                            <a href="{{ route('profile.show') }}"
                               class="px-5 py-2 border border-gray-700 text-base font-medium rounded-full text-gray-300 bg-gray-800 hover:bg-gray-700 transition duration-150 ease-in-out">
                                Annuler
                            </a>

                            {{-- Bouton de Sauvegarde (style indigo) --}}
                            <button type="submit"
                                    class="px-6 py-2 border border-transparent text-base font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 transition duration-150 ease-in-out transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                                Sauvegarder les changements
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
