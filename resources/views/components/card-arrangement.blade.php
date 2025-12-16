@props(['arrangement'])

<div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition bg-gray-50 flex flex-col relative">

    {{-- Infos de l'arrangement --}}
    <div class="mb-4">
        <h4 class="text-lg font-semibold text-gray-800">{{ $arrangement->nom }}</h4>
        <p class="text-sm text-gray-500">
            Créé le {{ $arrangement->created_at->format('d/m/Y') }}
            par <span class="font-medium text-indigo-600">{{ $arrangement->arrangeur->name ?? 'Inconnu' }}</span>
        </p>
    </div>

    {{-- Boutons --}}
    <div class="mt-4 flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0">

        {{-- Bouton Voir (redirige vers la page show) --}}
        <a href="{{ route('arrangements.show', $arrangement) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded transition w-full sm:w-auto text-center">
            Voir
        </a>

        {{-- Bouton Jouer --}}
        <label for="modal-toggle-{{ $arrangement->id }}"
               class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded transition w-full sm:w-auto text-center cursor-pointer">
            Jouer
        </label>

        @can('update', $arrangement)
            <a href="{{ route('arrangements.edit', $arrangement) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded transition w-full sm:w-auto text-center">
                Modifier
            </a>
        @endcan

        @can('delete', $arrangement)
            <form action="{{ route('arrangements.destroy', $arrangement) }}"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet arrangement ?');"
                  class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded transition w-full">
                    Supprimer
                </button>
            </form>
        @endcan
    </div>

    {{-- Modale Jouer --}}
    <input type="checkbox" id="modal-toggle-{{ $arrangement->id }}" class="hidden peer" />
    <div class="fixed inset-0 hidden peer-checked:flex items-center justify-center z-50">
        <div class="absolute inset-0 bg-black/25"></div>
        <div class="relative bg-white rounded-xl p-6 w-80 max-w-full shadow-2xl z-10">
            <h3 class="text-lg font-semibold mb-4">Fonctionnalité non disponible</h3>
            <p class="text-gray-700 mb-6">
                Cette fonctionnalité n'est pas encore implémentée.
            </p>
            <label for="modal-toggle-{{ $arrangement->id }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded w-full text-center cursor-pointer transition">
                Fermer
            </label>
        </div>
    </div>

    {{-- Bouton GÉNÉRER (s'affiche si le fichier audio est manquant et si on a les permissions) --}}
    @if (!$arrangement->fichier_audio)
        @can('update', $arrangement)
            @if(isset($instrumentsList) && $instrumentsList->count() > 0)
                {{-- Formulaire avec sélection d'instruments pour la génération --}}
                <form action="{{ route('arrangements.generate', $arrangement) }}" method="POST" class="w-full sm:w-auto flex items-center space-x-2">
                    @csrf
                    <select name="instruments[]" multiple class="border rounded px-2 py-1 text-sm bg-white">
                        @foreach($instrumentsList as $inst)
                            <option value="{{ $inst->nom }}">{{ $inst->nom }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded transition w-full sm:w-auto font-medium">
                        Générer (LenSymphony)
                    </button>
                </form>
            @else
                {{-- Rediriger vers la page détail pour choisir des options --}}
                <a href="{{ route('arrangements.show', $arrangement) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded transition w-full sm:w-auto font-medium text-center">
                    Générer (LenSymphony)
                </a>
            @endif
        @endcan
    @endif
</div>

<x-modales.delete-modale
    id="delete-arrangement-modal-{{ $arrangement->id }}"
    :nom="$arrangement->nom"
    :route="route('arrangements.destroy', $arrangement)"
/>
