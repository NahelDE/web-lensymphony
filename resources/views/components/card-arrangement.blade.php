@props(['arrangement'])

<div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition bg-gray-50">
    {{-- Infos de l'arrangement --}}
    <div class="mb-4">
        <h4 class="text-lg font-semibold text-gray-800">{{ $arrangement->nom }}</h4>
        <p class="text-sm text-gray-500">
            Créé le {{ $arrangement->created_at->format('d/m/Y') }}
            par <span class="font-medium text-indigo-600">{{ $arrangement->arrangeur->name ?? 'Inconnu' }}</span>
        </p>
    </div>

    {{-- Boutons sous le titre --}}
    <div class="flex flex-wrap gap-2">
        <button type="button"
                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded transition flex-1"
                onclick="alert('Cette fonctionnalité sera implémentée dans un sprint futur.')">
            Voir
        </button>

        <button type="button"
                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded transition flex-1"
                onclick="alert('Lecture des arrangements : fonctionnalité à venir.')">
            Jouer
        </button>

        @can('update', $arrangement)
            <a href="{{ route('arrangements.edit', $arrangement) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded transition flex-1 text-center">
                Modifier
            </a>
        @endcan

        @can('delete', $arrangement)
            <form action="{{ route('arrangements.destroy', $arrangement) }}"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet arrangement ?');"
                  class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition w-full">
                    Supprimer
                </button>
            </form>
        @endcan
    </div>
</div>
