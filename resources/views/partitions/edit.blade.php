<x-layouts.app title="Modification">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la partition : {{ $partition->titre ?? $partition->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- ERREURS --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <strong class="font-bold">Attention :</strong>
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ route('partitions.update', $partition) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')

                        {{-- TITRE --}}
                        <div class="mb-6">
                            <label for="titre" class="block text-sm font-bold text-gray-700 mb-2">
                                Titre de l'œuvre
                            </label>
                            <input
                                type="text"
                                name="titre"
                                id="titre"
                                required
                                class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring"
                                value="{{ old('titre', $partition->titre ?? $partition->nom) }}"
                            >
                        </div>

                        {{-- CATÉGORIE --}}
                        <div class="mb-6">
                            <label for="categorie" class="block text-sm font-bold text-gray-700 mb-2">
                                Catégorie
                            </label>
                            <input
                                type="text"
                                name="categorie"
                                id="categorie"
                                class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring"
                                value="{{ old('categorie', $partition->categorie) }}"
                            >
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-bold text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                rows="4"
                                class="shadow border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring"
                            >{{ old('description', $partition->description) }}</textarea>
                        </div>

                        {{-- MUSICXML --}}
                        <div class="mb-8">
                            <label for="fichier_musicxml" class="block text-sm font-bold text-gray-700 mb-2">
                                Fichier MusicXML (.xml / .musicxml)
                            </label>

                            @if($partition->fichier_musicxml)
                                <p class="text-sm text-gray-500 mb-2">
                                    Fichier actuel :
                                    <span class="font-mono text-indigo-600">
                                        {{ basename($partition->fichier_musicxml) }}
                                    </span>
                                </p>
                            @endif

                            <input
                                type="file"
                                name="fichier_musicxml"
                                id="fichier_musicxml"
                                accept=".xml,.musicxml"
                                class="block w-full text-sm text-gray-500
                                       file:mr-4 file:py-2 file:px-4
                                       file:rounded-full file:border-0
                                       file:text-sm file:font-semibold
                                       file:bg-indigo-50 file:text-indigo-700
                                       hover:file:bg-indigo-100"
                            >
                            <p class="text-xs text-gray-500 mt-1">
                                Laissez vide pour conserver le fichier MusicXML actuel.
                            </p>
                        </div>

                        {{-- PDF --}}
                        <div class="mb-8">
                            <label for="fichier_pdf" class="block text-sm font-bold text-gray-700 mb-2">
                                Fichier PDF
                            </label>

                            @if($partition->fichier_pdf)
                                <p class="text-sm text-gray-500 mb-2">
                                    Fichier actuel :
                                    <span class="font-mono text-purple-600">
                                        {{ basename($partition->fichier_pdf) }}
                                    </span>
                                </p>
                            @endif

                            <input
                                type="file"
                                name="fichier_pdf"
                                id="fichier_pdf"
                                accept=".pdf"
                                class="block w-full text-sm text-gray-500
                                       file:mr-4 file:py-2 file:px-4
                                       file:rounded-full file:border-0
                                       file:text-sm file:font-semibold
                                       file:bg-purple-50 file:text-purple-700
                                       hover:file:bg-purple-100"
                            >
                            <p class="text-xs text-gray-500 mt-1">
                                Laissez vide pour conserver le fichier PDF actuel.
                            </p>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="flex justify-end space-x-4">
                            <a
                                href="{{ route('partitions.show', $partition) }}"
                                class="text-gray-600 hover:text-gray-900 font-medium"
                            >
                                Annuler
                            </a>

                            <button
                                type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow transition"
                            >
                                Mettre à jour
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
