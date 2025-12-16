<x-layouts.app title="Modification">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier la partition') }} : {{ $partition->titre ?? $partition->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Affichage des erreurs --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <strong class="font-bold">Attention !</strong>
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulaire d'édition --}}
                    <form action="{{ route('partitions.update', $partition) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- 👈 TRÈS IMPORTANT pour la modification --}}

                        {{-- Titre --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="titre">
                                Titre de l'œuvre
                            </label>
                            {{-- On utilise old() pour garder la saisie en cas d'erreur, sinon on prend la valeur en BDD --}}
                            <input type="text" name="titre" id="titre" required
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   value="{{ old('titre', $partition->titre ?? $partition->nom) }}">
                        </div>

                        {{-- Catégorie --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="categorie">
                                Catégorie
                            </label>
                            <input type="text" name="categorie" id="categorie"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   value="{{ old('categorie', $partition->categorie) }}">
                        </div>

                        {{-- Description --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $partition->description) }}</textarea>
                        </div>

                        {{-- Fichier MusicXML (Optionnel à la modification) --}}
                        <div class="mb-8">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="fichier_musicxml">
                                Remplacer le fichier MusicXML (Optionnel)
                            </label>

                            @if($partition->fichier_musicxml)
                                <p class="text-sm text-gray-500 mb-2">
                                    Fichier actuel : <span class="font-mono text-indigo-600">{{ basename($partition->fichier_musicxml) }}</span>
                                </p>
                            @endif

                            <input type="file" name="fichier_musicxml" id="fichier_musicxml" accept=".xml,.musicxml"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                            <p class="text-xs text-gray-500 mt-1">Laissez vide pour conserver le fichier actuel.</p>
                        </div>

                        {{-- Boutons --}}
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('partitions.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">
                                Annuler
                            </a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow transition">
                                Mettre à jour
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
