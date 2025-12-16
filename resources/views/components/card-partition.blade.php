@props(['partition'])

<div class="block bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300
            dark:bg-gray-800 border border-gray-200 dark:border-gray-700 h-full flex flex-col">

    <div class="p-5 flex flex-col h-full">

        <div class="flex justify-between items-start mb-2">
            <h3 class="text-xl font-extrabold text-indigo-700 dark:text-indigo-400 leading-tight flex-grow pr-2">
                {{ $partition->nom }}
            </h3>
            <span
                class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full
                       dark:bg-blue-900 dark:text-blue-300 whitespace-nowrap">
                {{ $partition->categorie }}
            </span>
        </div>

        @if ($partition->description)
            <div class="mb-4 text-gray-600 dark:text-gray-400 text-sm italic line-clamp-2">
                {{ Str::limit($partition->description, 80) }}
            </div>
        @endif

        <div class="text-sm text-gray-600 dark:text-gray-300 mb-6 space-y-2 flex-grow">

            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="font-semibold mr-1">Compositeur :</span>
                {{ $partition->createur->name ?? $partition->createur->nom ?? 'Inconnu' }}
            </div>

            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="font-semibold mr-1">Ajoutée le :</span>
                {{ $partition->created_at->format('d M Y') }}
            </div>
        </div>

        <div class="flex justify-between items-center border-t pt-4 mt-auto">

            <a href="{{ route('partitions.show', $partition) }}"
               class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                Voir détails
            </a>

            <div class="flex space-x-3">

                @can('update', $partition)
                    <a href="{{ route('partitions.edit', $partition) }}"
                       class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                        Modifier
                    </a>
                @endcan

                    @if ($partition->arrangements->isEmpty())
                        @can('delete', $partition)
                            <form action="{{ route('partitions.destroy', $partition) }}"
                                  method="POST"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette partition ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Supprimer
                                </button>
                            </form>
                        @endcan
                    @else
                        {{-- Afficher un bouton désactivé ou un texte pour indiquer pourquoi la suppression est impossible --}}
                        <span class="text-gray-400 text-sm font-medium cursor-not-allowed" title="Impossible de supprimer : la partition a {{ $partition->arrangements->count() }} arrangement(s) associé(s).">
                        Supprimer
                    </span>
                    @endif
            </div>
        </div>

    </div>
</div>
