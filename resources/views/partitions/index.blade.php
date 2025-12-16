<x-layouts.app title="Catalogue Complet des Partitions">

    {{-- Header --}}
    <x-slot name="header">
        <h1 class="font-semibold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
            Catalogue complet des Partitions
        </h1>
    </x-slot>

    {{-- Titre + bouton Ajouter --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Explorez toutes nos compositions
            </h2>

            <p class="mt-2 text-gray-700">
                Retrouvez la liste des {{ $partitions->count() }} partitions que nous proposons sur LenSymphony.
            </p>
        </div>

        {{-- 🔒 Bouton Ajouter --}}
        @can('create', App\Models\Partition::class)
            <a href="{{ route('partitions.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow transition">
                + Ajouter une partition
            </a>
        @endcan
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Catalogue --}}
    @if($partitions->count() > 0)

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($partitions as $partition)
                <x-card-partition :partition="$partition" />
            @endforeach

        </div>

    @else
        <div class="text-center py-12 bg-gray-50 rounded-lg">
            <p class="text-gray-500 text-lg">
                Aucune partition trouvée dans le catalogue.
            </p>
        </div>
    @endif

</x-layouts.app>
