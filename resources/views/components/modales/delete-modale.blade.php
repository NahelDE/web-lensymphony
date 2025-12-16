@props([
    'partition' => null,
    'arrangement' => null,
    'model' => null,
    'route' => null,
    'nom' => null,
    'name' => null,
    'id' => null,
    'modelLabel' => null,
])

@php
    // Résolution du modèle (compatibilité :partition / :arrangement / :model)
    $model = $model ?? $partition ?? $arrangement;

    // Nom affiché (compatibilité :nom)
    $displayName = $name ?? $nom ?? ($model->titre ?? $model->nom ?? $model->name ?? null);

    // Type du modèle (ex: Partition, Arrangement)
    $type = $model ? strtolower(class_basename($model)) : null;

    // Libellé du type à afficher (ex: "Partition", "Arrangement")
    $typeLabel = $modelLabel ?? ($type ? \Illuminate\Support\Str::title($type) : 'élément');

    // ID de la modale (priorité: prop id, sinon généré depuis le modèle)
    $modalId = $id ?? ($model ? 'delete-' . \Illuminate\Support\Str::kebab($type) . '-modal-' . ($model->id ?? '0') : 'delete-modal');

    // Route finale pour la suppression : priorité à la prop route, sinon on construit une route nommée conventionnelle (pluralisation simple)
    if ($route) {
        $routeFinal = $route;
    } elseif ($model && $type) {
        $plural = \Illuminate\Support\Str::plural($type);
        try {
            $routeFinal = route($plural . '.destroy', $model);
        } catch (\Exception $e) {
            // Si la route nommée n'existe pas ou échoue, on met un fallback
            $routeFinal = '#';
        }
    } else {
        $routeFinal = '#';
    }

    $canSubmit = $routeFinal !== '#';
@endphp

{{-- Modale générique de suppression --}}
<div id="{{ $modalId }}"
     class="fixed inset-0 z-50 overflow-y-auto hidden"
     style="background-color: rgba(0, 0, 0, 0.5);"
     onclick="if (event.target.id === '{{ $modalId }}') { this.classList.add('hidden'); }">

    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

        {{-- Fond gris transparent (DOIT rester derrière) --}}
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        {{-- Contenu de la modale --}}
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full relative z-50">

            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" focusable="false">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.398 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Confirmation de suppression
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                Êtes-vous certain de vouloir supprimer {{ strtolower($typeLabel) }}
                                <strong>{{ $displayName ?? ('(ID: ' . ($model->id ?? '?)') . ')') }}</strong>
                                @if($model && $model->id)
                                    (ID: {{ $model->id }})
                                @endif
                                ? Cette action est irréversible.
                            </p>

                            @unless($canSubmit)
                                <p class="mt-2 text-xs text-yellow-700 bg-yellow-100 p-2 rounded">Action de suppression non disponible — route introuvable ou non fournie.</p>
                            @endunless
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">

                {{-- Formulaire de suppression si la route est disponible --}}
                @if($canSubmit)
                    <form action="{{ $routeFinal }}" method="POST" class="ml-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Confirmer la suppression
                        </button>
                    </form>
                @else
                    <button disabled
                            type="button"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-300 text-base font-medium text-white sm:ml-3 sm:w-auto sm:text-sm cursor-not-allowed">
                        Confirmer la suppression
                    </button>
                @endif

                {{-- Bouton pour Fermer la Modale --}}
                <button onclick="document.getElementById('{{ $modalId }}').classList.add('hidden')"
                        type="button"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>
