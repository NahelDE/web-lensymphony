<x-layouts.app title="Vue d'une partition">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">

            {{ $partition->titre ?? $partition->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                                {{ $partition->titre ?? $partition->nom }}
                            </h1>
                            <p class="text-sm text-gray-500">
                                Ajouté par
                                <span class="font-semibold text-indigo-600">{{ $partition->createur->name ?? 'Inconnu' }}</span>
                                le {{ \Carbon\Carbon::parse($partition->date_creation)->format('d/m/Y') }}
                            </p>
                            @if($partition->categorie)
                                <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mt-2">
                                    {{ $partition->categorie }}
                                </span>
                            @endif
                        </div>

                        <div class="flex space-x-2">
                            @can('update', $partition)
                                <a href="{{ route('partitions.edit', $partition) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition">
                                    Modifier
                                </a>
                            @endcan

                            @if ($partition->arrangements->isEmpty())
                                @can('delete', $partition)
                                    {{-- 1. Bouton qui Ouvre la Modale --}}
                                    <button onclick="document.getElementById('delete-modal-{{ $partition->id }}').classList.remove('hidden')"
                                            type="button"
                                            class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition">
                                        Supprimer
                                    </button>
                                @endcan
                            @else
                                @can('delete', $partition)
                                    {{-- Bouton Désactivé --}}
                                    <span title="Impossible de supprimer : la partition a {{ $partition->arrangements->count() }} arrangement(s) associé(s)."
                                          class="bg-red-300 text-white font-bold py-2 px-4 rounded cursor-not-allowed transition">
                                            Supprimer
                                        </span>
                                @endcan
                            @endif

                                {{-- ============================================= --}}
                                {{-- MODALE DE CONFIRMATION (CORRECTION Z-INDEX) --}}
                                {{-- ============================================= --}}
                                <div id="delete-modal-{{ $partition->id }}"
                                     class="fixed inset-0 z-50 overflow-y-auto hidden"
                                     style="background-color: rgba(0, 0, 0, 0.5);"

                                     {{-- Gère la fermeture en cliquant sur le fond noir --}}
                                     onclick="if (event.target.id === 'delete-modal-{{ $partition->id }}') { this.classList.add('hidden'); }">

                                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

                                        {{-- Le fond gris transparent (DOIT rester derrière) --}}
                                        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                                            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                                        </div>

                                        {{-- Contenu de la modale (AJOUT DE relative z-50 pour le faire apparaître au-dessus) --}}
                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full relative z-50">
                                            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                <div class="sm:flex sm:items-start">
                                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                        <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.398 16c-.77 1.333.192 3 1.732 3z" />
                                                        </svg>
                                                    </div>
                                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                            Confirmation de suppression
                                                        </h3>
                                                        <div class="mt-2">
                                                            <p class="text-sm text-gray-500">
                                                                Êtes-vous certain de vouloir supprimer la partition **{{ $partition->titre ?? $partition->nom }} (ID: {{ $partition->id }})**? Cette action est irréversible.
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">

                                                {{-- 2. Le VRAI Formulaire de Suppression --}}
                                                <form action="{{ route('partitions.destroy', $partition) }}" method="POST" class="ml-3">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                        Confirmer la suppression
                                                    </button>
                                                </form>

                                                {{-- Bouton pour Fermer la Modale --}}
                                                <button onclick="document.getElementById('delete-modal-{{ $partition->id }}').classList.add('hidden')"
                                                        type="button"
                                                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                                    Annuler
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>

                    <div class="prose max-w-none text-gray-700 mb-8">
                        <h3 class="text-xl font-semibold mb-2">Description</h3>
                        <p>{{ $partition->description ?? 'Aucune description fournie pour cette œuvre.' }}</p>
                    </div>

                    {{-- Section fichiers MusicXML et PDF --}}
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 flex flex-wrap justify-start items-center space-x-4 mb-6">

                        {{-- Bouton MusicXML --}}
                        <a
                            @if($partition->fichier_musicxml)
                                href="{{ route('partitions.download.musicxml', $partition) }}"
                            class="flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition"
                            @else
                                href="#"
                            class="flex items-center bg-gray-200 text-gray-500 font-bold py-2 px-4 rounded cursor-not-allowed pointer-events-none"
                            @endif
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Télécharger MusicXML
                        </a>

                        {{-- Bouton PDF (toujours affiché) --}}
                        <a
                            @if($partition->fichier_pdf)
                                href="{{ route('partitions.download.pdf', $partition) }}"
                            class="flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition"
                            @else
                                href="#"
                            class="flex items-center bg-gray-200 text-gray-500 font-bold py-2 px-4 rounded cursor-not-allowed pointer-events-none"
                            @endif
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Télécharger PDF
                        </a>


                    @if(!$partition->fichier_musicxml && !$partition->fichier_pdf)
                            <span class="text-gray-400 italic text-sm">Aucun fichier disponible</span>
                        @endif
                    </div>


                    {{-- Liste des arrangements --}}
                    <div class="mt-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-semibold">Arrangements associés</h3>

                            @can('create', [App\Models\Arrangement::class, $partition])
                                <a href="{{ route('arrangements.create', $partition) }}"
                                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                                    Ajouter un arrangement
                                </a>
                            @endcan
                        </div>

                        @if($partition->arrangements->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($partition->arrangements as $arrangement)
                                    <x-card-arrangement :arrangement="$arrangement" />
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic">Aucun arrangement associé pour cette partition.</p>
                        @endif
                    </div>


                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('partitions.index') }}"
                           class="text-gray-600 hover:text-gray-900 font-medium flex items-center">
                            ← Retour à la liste des partitions
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
