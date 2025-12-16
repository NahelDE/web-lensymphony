<x-auth-layout>
    <x-slot name="title">Vérification de votre compte</x-slot>

    <div class="card-body">
        <div class="mb-4">
            <p>Vous êtes inscrit, contemplez ce dur labeur !</p>
            <p>Hélas nous n'acceptons pas les bots ni les idiots,</p>
            <p>alors veuillez cliquer sur le lien reçu par mail pour vous vérifier.</p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success mb-4" style="color: green;">
                Un nouveau lien de vérification a été envoyé à l'adresse fournie.
            </div>
        @endif

        <div class="mt-4 d-flex justify-content-between">

            <a href="{{ route('accueil') }}" class="btn btn-outline-secondary w-100 mb-2">
                Retourner à l'accueil (Mode visiteur)
            </a>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">
                    Renvoyer l'e-mail
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link">
                    Déconnexion
                </button>
            </form>
        </div>
    </div>
</x-auth-layout>
