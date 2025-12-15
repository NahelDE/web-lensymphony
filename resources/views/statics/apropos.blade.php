@extends('components.layouts.app')

@section('title', 'À propos')

@section('content')
    <h2 class="text-2xl font-bold mb-6">
        À propos de LenSymphony
    </h2>

    <p class="mb-8 text-gray-700">
        LenSymphony est un projet académique développé dans le cadre
        de la SAÉ S3.A.01 à l’IUT de Lens. L’objectif est de concevoir
        une application web basée sur un système d’information complet
        pour la gestion de partitions musicales.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-card title="Projet pédagogique">
            Ce projet permet de mettre en pratique la conception
            d’un modèle de données, l’utilisation de Laravel
            et le travail en équipe.

            <x-slot name="footer">
                SAÉ S3.A.01
            </x-slot>
        </x-card>

        <x-card title="Technologies utilisées">
            L’application est développée avec Laravel, Blade,
            Tailwind CSS et une base de données SQLite.

            <x-slot name="footer">
                Stack moderne
            </x-slot>
        </x-card>

        <x-card title="Évolution du projet">
            LenSymphony est amené à évoluer au fil des sprints
            avec l’ajout de nouvelles fonctionnalités.

            <x-slot name="footer">
                Développement itératif
            </x-slot>
        </x-card>
    </div>
@endsection
