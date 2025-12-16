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
                                        <button onclick="document.getElementById('delete-modal-{{ $partition->id }}').classList.remove('hidden')"
                                                type="button"
                                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition">
                                            Supprimer
                                        </button>
                                    @endcan
                                @else
                                    @can('delete', $partition)
                                        <span title="Impossible de supprimer : la partition a {{ $partition->arrangements->count() }} arrangement(s) associé(s)."
                                              class="bg-red-300 text-white font-bold py-2 px-4 rounded cursor-not-allowed transition">
                                            Supprimer
                                        </span>
                                    @endcan
                                @endif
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

                        {{-- Bouton PDF (toujours affiché) --}}
                        <a
                            @if($partition->fichier_pdf)
                                href="{{ asset('storage/' . $partition->fichier_pdf) }}" target="_blank"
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
                            Ouvrir PDF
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
