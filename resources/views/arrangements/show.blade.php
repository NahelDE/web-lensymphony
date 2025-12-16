<x-layouts.app title="{{ $arrangement->nom }}">
    <div class="bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-2">{{ $arrangement->nom }}</h1>
        <p class="mb-2">Arrangeur : {{ $arrangement->arrangeur->name }}</p>
        <p class="mb-4">{{ $arrangement->description }}</p>

        @if($arrangement->fichier_audio)
            <audio controls class="mb-4">
                <source src="{{ asset('storage/' . $arrangement->fichier_audio) }}" type="audio/mpeg">
            </audio>
        @endif

        {{-- Likes / Dislikes --}}
        <div class="mb-4 flex space-x-2">
            <form action="{{ route('arrangements.like', $arrangement) }}" method="POST">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded
                        {{ $userLiked === true ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-blue-100' }}">
                    ❤️ Like ({{ $likesCount }})
                </button>
            </form>

            <form action="{{ route('arrangements.dislike', $arrangement) }}" method="POST">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded
                        {{ $userLiked === false ? 'bg-red-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-red-100' }}">
                    👎 Dislike ({{ $dislikesCount }})
                </button>
            </form>
        </div>

        <div class="space-y-3">
            @forelse($arrangement->commentaires as $commentaire)
                <x-card-commentaire :commentaire="$commentaire" />
            @empty
                <p class="text-gray-500 italic">Aucun commentaire pour l'instant.</p>
            @endforelse
        </div>

        {{-- Formulaire pour ajouter un commentaire --}}
        @auth
            <h3 class="text-lg font-semibold mb-2">Ajouter un commentaire</h3>
            <form action="{{ route('arrangements.commentaire.store', $arrangement) }}" method="POST" class="mb-4">
                @csrf
                <input type="text" name="titre" placeholder="Titre" class="border p-2 w-full mb-2" required>
                <textarea name="contenu" placeholder="Votre commentaire" class="border p-2 w-full mb-2" required></textarea>
                <input type="number" step="0.1" name="note" placeholder="Note /5" class="border p-2 mb-2" min="0" max="5" required>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Envoyer</button>
            </form>
        @endauth
    </div>
</x-layouts.app>
