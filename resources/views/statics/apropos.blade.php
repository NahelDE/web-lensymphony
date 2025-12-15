@extends('layouts.app')

@section('title', 'À propos')

@section('content')
    <h1 class="text-3xl font-extrabold text-gray-900 mb-4 dark:text-white">
        À propos de LenSymphony
    </h1>

    <p class="mb-10 text-lg text-gray-600 dark:text-gray-400">
        LenSymphony est un projet académique développé dans le cadre
        de la SAÉ S3.A.01 à l’IUT de Lens. L’objectif est de concevoir
        une application web basée sur un système d’information complet
        pour la gestion de partitions musicales.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <x-card title="Projet pédagogique">
            <p class="text-gray-600 dark:text-gray-300">
                Ce projet permet de mettre en pratique la conception
                d’un modèle de données, l’utilisation de Laravel
                et le travail en équipe.
            </p>
            <x-slot name="footer">
                <span class="text-sm font-semibold text-gray-500">
                    SAÉ S3.A.01
                </span>
            </x-slot>
        </x-card>

        <x-card title="Technologies utilisées">
            <p class="text-gray-600 dark:text-gray-300">
                L’application est développée avec Laravel, Blade,
                Tailwind CSS et une base de données SQLite.
            </p>
            <x-slot name="footer">
                <span class="text-sm font-semibold text-gray-500">
                    Stack moderne
                </span>
            </x-slot>
        </x-card>

        <x-card title="Évolution du projet">
            <p class="text-gray-600 dark:text-gray-300">
                LenSymphony est amené à évoluer au fil des sprints
                avec l’ajout de nouvelles fonctionnalités.
            </p>
            <x-slot name="footer">
                <span class="text-sm font-semibold text-gray-500">
                    Développement itératif
                </span>
            </x-slot>
        </x-card>
    </div>
@endsection
