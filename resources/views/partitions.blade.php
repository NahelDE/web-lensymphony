@extends('layouts.app')

@section('title', 'Partitions')

@section('content')
    <h2 class="text-2xl font-bold mb-6">
        Liste des partitions
    </h2>

    <p class="mb-8 text-gray-700">
        Retrouvez ici les partitions disponibles sur LenSymphony.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($partitions as $partition)
            <x-partition-card
                :nom="$partition->nom"
                :categorie="$partition->categorie"
                :createur="$partition->createur"
            >
                <x-slot name="footer">
                    Partition disponible
                </x-slot>
            </x-partition-card>
        @endforeach
    </div>
@endsection
