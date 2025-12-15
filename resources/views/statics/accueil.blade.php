@extends('components.layouts.app')

@section('title', 'Accueil')

@section('content')
    <h2 class="text-2xl font-bold mb-6">
        Bienvenue sur LenSymphony
    </h2>

    <p class="mb-8 text-gray-700">
        LenSymphony est une application web permettant de gérer,
        arranger et écouter des partitions musicales au format MusicXML.
    </p>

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
