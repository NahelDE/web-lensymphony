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

    {{-- LECTEUR AUDIO HTML5 (Le bouton "Jouer" est intégré aux contrôles du lecteur) --}}
    <div class="mb-4 pt-2 border-t border-gray-200">
        @if ($arrangement->fichier_audio)
            <audio controls class="w-full h-10">
                {{-- Amélioration pour la détection du type MIME basée sur le chemin --}}
                <source src="{{ asset('storage/' . $arrangement->fichier_audio) }}"
                        type="{{ 'audio/' . pathinfo($arrangement->fichier_audio, PATHINFO_EXTENSION) }}">
                Votre navigateur ne supporte pas la lecture audio.
            </audio>
        @else
            <div class="p-3 bg-yellow-100 rounded text-sm text-yellow-800">
                Fichier audio manquant.
            </div>
        @endif
    </div>
    {{-- FIN LECTEUR AUDIO --}}


    {{-- Boutons d'action : Modifier / Supprimer / Générer (si nécessaire) --}}
    <div class="mt-4 flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0 justify-end">

        {{-- Bouton MODIFIER --}}
        @can('update', $arrangement)
            <a href="{{ route('arrangements.edit', $arrangement) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded transition w-full sm:w-auto text-center font-medium">
                Modifier
            </a>
        @endcan

        {{-- Bouton GÉNÉRER (s'affiche si le fichier audio est manquant et si on a les permissions) --}}
        @if (!$arrangement->fichier_audio)
            @can('update', $arrangement)
                {{-- Nous utiliserons une requête POST pour déclencher l'action de génération --}}
                <form action="{{ route('arrangements.generate', $arrangement) }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded transition w-full font-medium">
                        Générer (LenSymphony)
                    </button>
                </form>
            @endcan
        @endif

        {{-- Bouton SUPPRIMER (déclenche la modale) --}}
        @can('delete', $arrangement)
            {{-- 1. Bouton qui Ouvre la Modale --}}
            <button onclick="document.getElementById('delete-arrangement-modal-{{ $arrangement->id }}').classList.remove('hidden')"
                    type="button"
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded transition w-full font-medium sm:w-auto">
                Supprimer
            </button>
        @endcan

    </div>
</div>

{{-- 2. Inclusion de la Modale de Suppression (à placer après le div principal) --}}
<x-modales.delete-modale
    id="delete-arrangement-modal-{{ $arrangement->id }}"
    :nom="$arrangement->nom"
    :route="route('arrangements.destroy', $arrangement)"
/>
