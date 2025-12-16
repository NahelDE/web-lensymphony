@props(['commentaire'])

<div class="border p-4 rounded-lg bg-white dark:bg-gray-100 shadow-sm hover:shadow-md transition">
    {{-- En-tête --}}
    <div class="flex justify-between items-center mb-2">
        {{-- Commentateur et arrangement en haut à gauche --}}
        <div class="flex flex-wrap gap-2 items-center">
            <span class="font-semibold text-indigo-600 dark:text-indigo-700">
                {{ $commentaire->user->name }}
            </span>
            <span class="text-gray-500 dark:text-gray-600">sur</span>
            <span class="font-semibold text-green-600 dark:text-green-700">
                {{ $commentaire->arrangement->nom ?? 'Arrangement supprimé' }}
            </span>
        </div>

        {{-- Date en haut à droite --}}
        <span class="text-gray-400 dark:text-gray-500 text-sm">
            {{ $commentaire->created_at->format('d/m/Y H:i') }}
        </span>
    </div>

    {{-- Titre --}}
    <p class="font-semibold text-gray-900 dark:text-gray-800 mb-1">{{ $commentaire->titre }}</p>

    {{-- Contenu --}}
    <p class="text-gray-700 dark:text-gray-700">{{ $commentaire->contenu }}</p>

    {{-- Note --}}
    <p class="text-gray-600 dark:text-gray-600 text-sm mt-2">Note : {{ $commentaire->note }}/5</p>

    {{-- Actions (modifier / supprimer) en bas --}}
    @if(auth()->id() === $commentaire->id_user || auth()->user()->isAdmin())
        <div class="flex justify-end space-x-2 mt-3">
            <a href="{{ route('commentaires.edit', $commentaire) }}"
               class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-xs">
                Modifier
            </a>

            <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST" onsubmit="return confirm('Supprimer ce commentaire ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs">
                    Supprimer
                </button>
            </form>
        </div>
    @endif
</div>
