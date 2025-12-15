<nav class="flex items-center space-x-4">
    {{-- Liens principaux de LenSymphony --}}
    <a href="{{ route('accueil') }}" class="text-blue-200 hover:underline">Accueil</a>
    <a href="{{ route('partitions') }}" class="text-blue-200 hover:underline">Partitions</a>
    <a href="{{ route('apropos') }}" class="text-blue-200 hover:underline">À propos</a>
    <a href="{{ route('contact') }}" class="text-blue-200 hover:underline">Contact</a>

    {{-- VISITEURS NON CONNECTÉS --}}
    @guest()
        <a href="{{ route('register') }}" class="text-blue-200 hover:underline">
            <i class="fas fa-id-card"></i> Enregistrement
        </a>
        <a href="{{ route('login') }}" class="text-blue-200 hover:underline">
            <i class="fas fa-right-to-bracket"></i> Connexion
        </a>
    @endguest

    {{-- UTILISATEURS CONNECTÉS --}}
    @auth()
        {{-- Lien simple vers le Profil (sans dropdown Alpine) --}}
        <a href="#" class="text-blue-200 font-semibold hover:underline border-l pl-4 border-blue-200">
            {{ Auth::user()->nom }} (Profil)
        </a>

        {{-- Formulaire de Déconnexion --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-blue-200 hover:underline flex items-center gap-1">
                <i class="fas fa-right-from-bracket"></i> Déconnexion
            </button>
        </form>
    @endauth
</nav>
