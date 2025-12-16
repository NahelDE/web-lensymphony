<nav class="bg-gray-700 dark:bg-gray-800 text-white shadow-md">
    <div class="container mx-auto px-6 py-3">

        <div class="flex items-center space-x-6 text-lg">

            {{-- Liens principaux de LenSymphony --}}
            <a href="{{ route('accueil') }}" class="text-blue-200 hover:text-yellow-400 transition-colors">Accueil</a>
            <a href="{{ route('partitions.index') }}" class="text-blue-200 hover:text-yellow-400 transition-colors">Partitions</a>
            <a href="{{ route('apropos') }}" class="text-blue-200 hover:text-yellow-400 transition-colors">À propos</a>
            <a href="{{ route('contact') }}" class="text-blue-200 hover:text-yellow-400 transition-colors">Contact</a>

            {{-- Utilisation de 'ml-auto' pour pousser les liens de Connexion/Profil à droite --}}
            <div class="flex items-center space-x-4 ml-auto">

                {{-- VISITEURS NON CONNECTÉS --}}
                @guest()
                    <a href="{{ route('register') }}" class="text-blue-200 hover:text-yellow-400 transition-colors font-medium flex items-center gap-1">
                        <i class="fas fa-id-card"></i> Enregistrement
                    </a>
                    <a href="{{ route('login') }}" class="text-blue-200 hover:text-yellow-400 transition-colors font-medium flex items-center gap-1">
                        <i class="fas fa-right-to-bracket"></i> Connexion
                    </a>
                @endguest

                {{-- UTILISATEURS CONNECTÉS --}}
                @auth()
                    {{-- Affichage simple du nom de l'utilisateur --}}
                    <span class="text-blue-200 font-semibold border-l pl-4 border-blue-400">
                        <a href="{{route('profile.show')}}" class="text-blue-200 hover:text-red-400 transition-colors font-medium flex items-center gap-1">
                            {{ Auth::user()->name }}
                        </a>
                    </span>

                    {{-- Formulaire de Déconnexion --}}
                    <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                        @csrf
                        <button type="submit" class="text-blue-200 hover:text-red-400 transition-colors font-medium flex items-center gap-1">
                            <i class="fas fa-right-from-bracket"></i> Déconnexion
                        </button>
                    </form>
                @endauth
            </div>

        </div>

    </div>
</nav>
