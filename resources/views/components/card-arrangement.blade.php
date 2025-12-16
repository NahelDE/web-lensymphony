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


    {{-- Boutons d'action : Voir / Jouer / Modifier / Supprimer / Générer --}}
    <div class="mt-4 flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0 justify-end">

        {{-- BOUTON VOIR (détails de l'arrangement) --}}
        <a href="#"
           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded transition w-full sm:w-auto text-center font-medium">
            Voir
        </a>

        {{-- BOUTON JOUER --}}
        @if ($arrangement->fichier_audio)
            <button id="play-btn-{{ $arrangement->id }}"
                    type="button"
                    onclick="(function(){const a=document.getElementById('audio-{{ $arrangement->id }}'); const b=document.getElementById('play-btn-{{ $arrangement->id }}'); if(!a) return; if(a.paused){ a.play(); b.innerText='Pause'; } else { a.pause(); b.innerText='Jouer'; } a.addEventListener('ended', function(){ b.innerText='Jouer'; }); })()"
                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded transition w-full sm:w-auto font-medium">
                Jouer
            </button>
        @else
            <button disabled aria-disabled="true" class="bg-green-300 text-white px-3 py-2 rounded transition w-full sm:w-auto font-medium cursor-not-allowed">
                Jouer
            </button>
        @endif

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

<x-modales.delete-modale
    id="delete-arrangement-modal-{{ $arrangement->id }}"
    :nom="$arrangement->nom"
    :route="route('arrangements.destroy', $arrangement)"
/>
