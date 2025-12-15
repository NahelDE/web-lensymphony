@extends('layouts.app')

@section('title', 'Nos Partitions')

@section('content')
    <h2 class="text-2xl font-bold mb-6">
        Voici une liste de nos partitions
    </h2>

    <p class="mb-8 text-gray-700">
        Retrouvez ici une liste des partitions que nous proposons sur notre site
    </p>

    @if($partitions->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partitions as $partition)
                <x-card-partition :partition="$partition" />
            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">
                Aucune partition trouvée correspondante aux critères.
            </p>
            <a href="{{ route('partitions.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-700 font-medium">
                Voir toutes les partitions
            </a>
        </div>
    @endif

@endsection
