<x-layouts.app title="Création d'une partition">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ajouter une nouvelle partition') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Affichage des erreurs globales --}}
                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <strong class="font-bold">Oups !</strong>
                            <span class="block sm:inline">Il y a des problèmes avec votre saisie.</span>
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{--
                        IMPORTANT : enctype="multipart/form-data" est OBLIGATOIRE
                        pour pouvoir envoyer des fichiers (MusicXML, PDF, etc.)
                    --}}
                    <form action="{{ route('partitions.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Titre --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="titre">
                                Titre de l'œuvre
                            </label>
                            <input type="text" name="titre" id="titre" required
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('titre') border-red-500 @enderror"
                                   value="{{ old('titre') }}"
                                   placeholder="Ex: Symphonie n°5">
                            @error('titre')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Catégorie (Optionnel) --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="categorie">
                                Catégorie / Genre
                            </label>
                            <input type="text" name="categorie" id="categorie"
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   value="{{ old('categorie') }}"
                                   placeholder="Ex: Classique, Jazz, Rock...">
                        </div>

                        {{-- Description --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                                Description (Optionnel)
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                      placeholder="Ajoutez des détails sur l'arrangement, le compositeur, etc.">{{ old('description') }}</textarea>
                        </div>

                        {{-- Fichier MusicXML --}}
                        <div class="mb-8">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="fichier_musicxml">
                                Fichier MusicXML (.xml, .musicxml)
                            </label>
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Cliquez pour upload</span></p>
                                        <p class="text-xs text-gray-500">XML, MUSICXML (MAX. 10MB)</p>
                                    </div>
                                    {{-- L'input réel est ici --}}
                                    <input id="dropzone-file" type="file" name="fichier_musicxml" class="hidden" accept=".xml,.musicxml" />
                                </label>
                            </div>
                            @error('fichier_musicxml')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('partitions.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">
                                Annuler
                            </a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow-lg transition transform hover:scale-105">
                                Enregistrer la partition
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
