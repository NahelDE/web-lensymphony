<x-layouts.app>
    {{-- On utilise x-slot pour le header si votre layout le supporte, sinon cela sera ignoré --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Partitions Musicales') }}
        </h2>
    </x-slot>

    {{-- PAS de @section('content') ici, on écrit directement dans le composant --}}

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- En-tête : Titre + Bouton Créer --}}
            <div class="flex justify-between items-center mb-6 px-4 sm:px-0">
                <h1 class="text-3xl font-bold text-gray-800">Liste des Partitions</h1>

                {{-- 🔒 SÉCURITÉ : Le bouton n'apparaît que pour les Arrangeurs et Admins --}}
                @can('create', App\Models\Partition::class)
                    <a href="{{ route('partitions.create') }}"
                       class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition">
                        + Ajouter une partition
                    </a>
                @endcan
            </div>

            {{-- Message de succès --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Liste des partitions --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if($partitions->isEmpty())
                        <div class="text-center py-10">
                            <p class="text-gray-500 text-lg">Aucune partition disponible pour le moment.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($partitions as $partition)
                                <div class="border border-gray-200 rounded-lg p-5 hover:shadow-lg transition duration-300 bg-gray-50">

                                    {{-- Titre --}}
                                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $partition->titre }}</h3>

                                    {{-- Auteur --}}
                                    <p class="text-sm text-gray-600 mb-4">
                                        Proposé par : <span class="font-semibold text-indigo-600">
                                            {{ $partition->createur->name ?? 'Utilisateur inconnu' }}
                                        </span>
                                    </p>

                                    {{-- Date --}}
                                    <p class="text-xs text-gray-400 mb-4">
                                        Ajouté le {{ \Carbon\Carbon::parse($partition->date_creation)->format('d/m/Y') }}
                                    </p>

                                    {{-- Actions --}}
                                    <div class="flex justify-between items-center mt-4 border-t pt-4">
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

                                            @can('delete', $partition)
                                                <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
