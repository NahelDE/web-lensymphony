@extends('layouts.app')

@section('title', 'Accueil')
{{--
<x-layouts.app : title = "accueil"> #contenu </x-layouts.app>
enlever section
--}}
@section('content')
    <h2 class="text-3xl font-bold mb-4 text-gray-800 dark:text-white">
        Bienvenue sur LenSymphony
    </h2>

    <p class="mb-10 text-lg text-gray-600 dark:text-gray-400">
        LenSymphony est une application web permettant de gérer,
        arranger et écouter des partitions musicales au format MusicXML.
    </p>

    <h3 class="text-2xl font-semibold mb-6 text-indigo-700 dark:text-indigo-400 border-b pb-2">
        Nos Partitions à la Une
    </h3>

    @if(isset($partitions) && $partitions->count() > 0)

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($partitions as $partition)
                {{-- L'appel <x-card-partition :partition="$partition" /> est correct --}}
                <x-card-partition :partition="$partition" />
            @endforeach

        </div>

        <div class="text-center mt-10">
            {{-- CORRECTION du texte du lien et ajout d'un compte total si la variable existe (ex: $partitionsTotal) --}}
            <a href="{{ route('partitions') }}"
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 transition">
                Voir toutes les partitions &rarr;
                {{-- Optionnel : si le contrôleur passe le compte total --}}
                @if(isset($partitionsTotal))
                    (Catalogue complet : {{ $partitionsTotal }})
                @endif
            </a>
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
                Accès libre
            </x-slot>
        </x-card>

        <x-card title="Créer un compte">
            Inscrivez-vous pour accéder aux fonctionnalités avancées.
            <x-slot name="footer">
                Inscription gratuite
            </x-slot>
        </x-card>

        <x-card title="Créer des arrangements">
            Créez des arrangements musicaux personnalisés.
            <x-slot name="footer">
                Réservé aux arrangeurs
            </x-slot>
        </x-card>
    </div>
@endsection
