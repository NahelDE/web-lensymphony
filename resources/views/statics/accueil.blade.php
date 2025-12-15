@extends('layouts.app')

@section('title', 'Accueil')
{{--
<x-layouts.app : title = "accueil"> #contenu </x-layouts.app>
enlever section
--}}
@section('content')

    <div class="relative bg-gray-800 rounded-xl overflow-hidden shadow-2xl mb-12">
        <div class="relative z-10 p-10 lg:p-16 text-center">

            <h1 class="text-4xl lg:text-5xl font-extrabold text-white mb-4 tracking-tight">
                🎵 LenSymphony : L'Harmonie Numérique
            </h1>

            <p class="mb-8 text-xl text-gray-300 max-w-3xl mx-auto">
                LenSymphony est une application web dédiée à la gestion,
                à l'arrangement et à l'écoute de partitions musicales au format MusicXML.
            </p>

            <a href="{{ route('partitions') }}"
               class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-bold rounded-full shadow-lg text-gray-900 bg-yellow-400 hover:bg-yellow-300 transition duration-300 transform hover:scale-105">
                Explorer les Partitions
                <svg class="ml-2 -mr-1 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
        Commencez votre expérience musicale
    </h2>

    <h3 class="text-2xl font-semibold mb-6 text-indigo-700 dark:text-indigo-400 border-b pb-2">
        Nos Partitions à la Une
    </h3>

    @if(isset($partitions) && $partitions->count() > 0)

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($partitions as $partition)
                <x-card-partition :partition="$partition" />
            @endforeach

        </div>

        <div class="text-center mt-10">
                @if(isset($partitionsTotal))
                    (Catalogue complet : {{ $partitionsTotal }})
                @endif
        </div>

    @else
        <div class="text-center py-12 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <p class="mt-4 text-gray-500 dark:text-gray-400 text-lg">
                Aucune partition n'est encore disponible.
            </p>
        </div>
    @endif

    <hr class="my-12 border-gray-200 dark:border-gray-700">

    <h3 class="text-2xl font-semibold mb-6 text-indigo-700 dark:text-indigo-400 border-b pb-2">
        Fonctionnalités Clés
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <x-card title="Découvrir les partitions">
            Consultez les partitions disponibles dans l’application.
            <x-slot name="footer">
                <a href="{{ route('partitions') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-500 transition-colors dark:text-blue-400">
                    Accès libre et immédiat
                </a>
            </x-slot>
        </x-card>

        <x-card title="Créer un compte personnalisé">
            <p class="text-gray-600 dark:text-gray-400">
                Inscrivez-vous gratuitement pour sauvegarder vos favoris et accéder aux fonctionnalités avancées.
            </p>
            <x-slot name="footer">
                <a href="#" class="text-sm font-semibold text-green-600 hover:text-green-500 transition-colors dark:text-green-400">
                    Inscription rapide et gratuite
                </a>
            </x-slot>
        </x-card>

        <x-card title="Créer des arrangements MusicXML">
            <p class="text-gray-600 dark:text-gray-400">
                Outillez-vous pour modifier et créer des arrangements musicaux personnalisés et les partager avec la communauté.
            </p>
            <x-slot name="footer">
                <span class="text-sm font-semibold text-red-600 dark:text-red-400">
                    Fonctionnalité réservée aux arrangeurs
                </span>
            </x-slot>
        </x-card>
    </div>
@endsection
