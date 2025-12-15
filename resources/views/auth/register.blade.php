<x-layouts.auth>
    <x-slot name="title">
        Créer un compte LenSymphony
    </x-slot>

    {{-- Conteneur stylisé (la "carte") --}}
    <div class="bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700 w-full max-w-md mx-auto">

        {{-- En-tête du formulaire --}}
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-black mb-2 leading-tight">
                Créer un compte <span class="text-indigo-400">LenSymphony</span>
            </h1>
            {{-- Texte passé en text-black --}}
            <p class="text-sm text-black">
                Déjà inscrit ?
                <a class="text-indigo-500 hover:text-indigo-400 font-semibold transition duration-150"
                   href="{{ route('login') }}">
                    Connectez-vous ici
                </a>
            </p>
        </div>

        {{-- Affichage général des erreurs de validation (couleurs d'erreur conservées) --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                <p class="font-bold mb-2">Oups ! Les erreurs suivantes ont été détectées :</p>
                <ul class="list-disc ml-5 space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            {{-- CHAMP NOM D'UTILISATEUR (CORRIGÉ : name="nom" pour correspondre à l'erreur) --}}
            <div>
                {{-- Label passé en text-black --}}
                <label for="nom" class="text-black mb-1 block">Nom d'utilisateur</label>
                {{-- ID et Name sont maintenant 'nom' --}}
                <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required autofocus
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-black placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('nom') border-red-500 @enderror" />
                @error('nom') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Email --}}
            <div>
                {{-- Label passé en text-black --}}
                <label for="email" class="text-black mb-1 block">Adresse mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-black placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Mot de passe --}}
            <div>
                {{-- Label passé en text-black --}}
                <label for="password" class="text-black mb-1 block">Mot de passe</label>
                <input id="password" type="password" name="password" required
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-black placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror" />
                @error('password') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Confirmation du Mot de passe --}}
            <div>
                {{-- Label passé en text-black --}}
                <label for="password_confirmation" class="text-black mb-1 block">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-black placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500" />
            </div>

            {{-- Bouton d'inscription (Style Indigo) --}}
            <button type="submit"
                    class="w-full mt-6 py-3 px-4 font-bold rounded-full text-black bg-indigo-600 hover:bg-indigo-700 shadow-lg transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                S'inscrire
            </button>
        </form>
    </div>
</x-layouts.auth>
