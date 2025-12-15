<x-layouts.auth>
    <x-slot name="title">
        Connexion au compte
    </x-slot>

    {{-- Conteneur stylisé (la "carte") --}}
    <div class="bg-gray-900/90 backdrop-blur-sm p-10 rounded-3xl shadow-2xl shadow-indigo-500/20 border border-gray-700 w-full max-w-md mx-auto">

        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-white mb-2 leading-tight">
                Connectez-vous à <span class="text-indigo-400">LenSymphony</span>
            </h1>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            {{-- AFFICHAGE DES ERREURS DE FORTIFY ET DE VALIDATION --}}
            @if ($errors->any())
                {{-- Fortify renvoie souvent l'erreur dans $errors, qui affiche : "These credentials do not match our records." --}}
                <div class="mb-6 p-4 bg-red-900/50 text-red-300 rounded-xl border border-red-700 shadow-inner">
                    <p class="font-bold mb-2">Erreur de connexion :</p>
                    <ul class="list-disc ml-5 space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Champ Email --}}
            <div>
                <label for="email" class="block text-white mb-1">Adresse Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror">
                @error('email') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Champ Mot de passe --}}
            <div>
                <label for="password" class="block text-white mb-1">Mot de passe</label>
                <input id="password" type="password" name="password" required
                       class="w-full bg-gray-700/50 border border-gray-600 rounded-lg p-3 text-white placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-400 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between">
                {{-- Se souvenir de moi --}}
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="h-4 w-4 text-indigo-600 bg-gray-800 border-gray-600 rounded focus:ring-indigo-500">
                    <label for="remember_me" class="ml-2 block text-sm text-white">
                        Se souvenir de moi
                    </label>
                </div>

                {{-- Lien mot de passe oublié --}}
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-500 hover:text-indigo-400 font-semibold transition duration-150">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            {{-- Bouton de Connexion --}}
            <button type="submit"
                    class="w-full mt-6 py-3 px-4 font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-indigo-500 focus:ring-opacity-50">
                Se connecter
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-white">
                Pas de compte ?
                <a href="{{ route('register') }}" class="text-indigo-500 hover:text-indigo-400 font-semibold transition duration-150">
                    S'inscrire ici
                </a>
            </p>
        </div>
    </div>
</x-layouts.auth>
