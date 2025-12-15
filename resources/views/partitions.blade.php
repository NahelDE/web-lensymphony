@extends('layouts.app')

@section('titre', 'Nos Partitions')

@section('content')
    <h1 class="text-3xl font-extrabold text-gray-900 mb-4">
        Toutes nos partitions
    </h1>

    <p class="mb-8 text-lg text-gray-600">
        Retrouvez ici une liste complète des partitions que nous proposons sur notre site.
    </p>

    @if($partitions->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partitions as $partition)
                <x-card-partition :partition="$partition" />
            @endforeach
        </div>
    @else
        <div class="text-center p-12 bg-gray-50 border border-gray-200 rounded-xl shadow-inner">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2-12H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2z" />
            </svg>
            <h3 class="mt-2 text-xl font-medium text-gray-900 dark:text-white">
                Aucune partition disponible
            </h3>
            <p class="mt-1 text-gray-500 dark:text-gray-400">
                Veuillez vérifier les filtres ou revenir plus tard.
            </p>
            <a href="{{ route('partitions.index') }}" class="mt-6 inline-block text-base font-medium text-blue-600 hover:text-blue-500">
                Actualiser la liste
            </a>
        </div>
    @endif

@endsection
