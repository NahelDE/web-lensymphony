<x-layouts.app title="Catalogue Complet des Partitions">

    <x-slot name="header">
        <h1 class="font-semibold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            Catalogue complet des Partitions
        </h1>
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Explorez toutes nos compositions
            </h2>
            <p class="mt-2 text-gray-700">
                {{-- Utilisation de total() pour afficher le nombre réel de résultats filtrés --}}
                Retrouvez la liste des {{ $partitions instanceof \Illuminate\Pagination\LengthAwarePaginator ? $partitions->total() : $partitions->count() }} partitions disponibles.
            </p>
        </div>

        @can('create', App\Models\Partition::class)
            <a href="{{ route('partitions.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition">
                + Ajouter une partition
            </a>
        @endcan
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm mb-8 border border-gray-100">
        <form action="{{ route('partitions.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Titre de l'œuvre</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Ex: Sonate, Symphonie..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label for="compositeur" class="block text-sm font-medium text-gray-700 mb-1">Compositeur</label>
                <input type="text" name="compositeur" id="compositeur" value="{{ request('compositeur') }}"
                       placeholder="Nom de l'auteur..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label for="categorie" class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select name="categorie" id="categorie" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('categorie') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition">
                    Filtrer
                </button>

                @if(request()->anyFilled(['search', 'categorie', 'compositeur']))
                    <a href="{{ route('partitions.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded transition flex items-center justify-center">
                        Effacer
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($partitions->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partitions as $partition)
                <x-card-partition :partition="$partition" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $partitions->links() }}
        </div>

    @else
        <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="mt-4 text-gray-500 text-lg">Aucune partition ne correspond à vos critères de recherche.</p>
            <a href="{{ route('partitions.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium mt-2 inline-block underline">
                Afficher tout le catalogue
            </a>
        </div>
    @endif

</x-layouts.app>
