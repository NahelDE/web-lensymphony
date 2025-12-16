@props(['arrangement'])

<div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition bg-gray-50 flex flex-col relative">

    {{-- Infos de l'arrangement --}}
    <div class="mb-4">
        <h4 class="text-lg font-bold text-gray-800">{{ $arrangement->nom }}</h4>
        <p class="text-sm text-gray-500">
            Créé le {{ $arrangement->created_at->format('d/m/Y') }}
            par <span class="font-medium text-indigo-600">{{ $arrangement->arrangeur->name ?? 'Inconnu' }}</span>
        </p>
    </div>

    {{-- LECTEUR AUDIO HTML5 (représente la fonction "Jouer") --}}
    <div class="mb-4 pt-2 border-t border-gray-200">
        @if ($arrangement->fichier_audio)
            {{-- Le lecteur lui-même est la fonction "Jouer" --}}
            <audio controls class="w-full h-10">
                <source src="{{ asset('storage/' . $arrangement->fichier_audio) }}"
                        type="{{ str_ends_with($arrangement->fichier_audio, '.mp3') ? 'audio/mp3' : (str_ends_with($arrangement->fichier_audio, '.ogg') ? 'audio/ogg' : 'audio/wav') }}">
                Votre navigateur ne supporte pas la lecture audio.
            </audio>
        @else
            <div class="p-3 bg-yellow-100 rounded text-sm text-yellow-800">
                Fichier audio manquant. Lecture impossible.
            </div>
        @endif
    </div>
    {{-- FIN LECTEUR AUDIO --}}


    {{-- Boutons d'action (Modifier et Supprimer) --}}
    <div class="mt-4 flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0 justify-end">

        {{-- Bouton Modifier --}}
        @can('update', $arrangement)
            <a href="{{ route('arrangements.edit', $arrangement) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded transition w-full sm:w-auto text-center font-medium">
                Modifier
            </a>
        @endcan

        {{-- Bouton Supprimer --}}
        @can('delete', $arrangement)
            <form action="{{ route('arrangements.destroy', $arrangement) }}"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet arrangement ({{ $arrangement->nom }}) ?');"
                  class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded transition w-full font-medium">
                    Supprimer
                </button>
            </form>
        @endcan
    </div>
</div>
