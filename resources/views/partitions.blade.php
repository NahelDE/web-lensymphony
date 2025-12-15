@extends('components.layouts.app')

@section('title', 'Catalogue Complet des Partitions')

@section('header')
    <h1 class="font-semibold text-3xl text-gray-800 dark:text-gray-200 leading-tight">
        Catalogue complet des Partitions
    </h1>
@endsection

@section('content')
    <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white">
        Explorez toutes nos compositions
    </h2>

    <p class="mb-8 text-gray-700 dark:text-gray-400">
        Retrouvez la liste des {{ $partitions->count() }} partitions que nous proposons sur LenSymphony.
    </p>

    @if($partitions->count() > 0)

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($partitions as $partition)

                <x-card-partition :partition="$partition"/>

            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">
                Aucune partition trouvée dans le catalogue.
            </p>
        </div>
    @endif
@endsection
