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

                    <form action="{{ route('partitions.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Titre --}}
                        <div class="mb-6">
                            <label for="titre" class="block text-gray-700 text-sm font-bold mb-2">Titre de l'œuvre</label>
                            <input type="text" name="titre" id="titre" required
                                   class="shadow border rounded w-full py-2 px-3 text-gray-700 @error('titre') border-red-500 @enderror"
                                   value="{{ old('titre') }}" placeholder="Ex: Symphonie n°5">
                            @error('titre')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Catégorie --}}
                        <div class="mb-6">
                            <label for="categorie" class="block text-gray-700 text-sm font-bold mb-2">Catégorie / Genre</label>
                            <input type="text" name="categorie" id="categorie"
                                   class="shadow border rounded w-full py-2 px-3 text-gray-700"
                                   value="{{ old('categorie') }}" placeholder="Ex: Classique, Jazz, Rock...">
                        </div>

                        {{-- Description --}}
                        <div class="mb-6">
                            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description (Optionnel)</label>
                            <textarea name="description" id="description" rows="4"
                                      class="shadow border rounded w-full py-2 px-3 text-gray-700"
                                      placeholder="Ajoutez des détails sur l'arrangement, le compositeur, etc.">{{ old('description') }}</textarea>
                        </div>

                        {{-- MusicXML --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="fichier_musicxml">
                                Fichier MusicXML (.xml, .musicxml)
                            </label>
                            <input type="file" name="fichier_musicxml" id="fichier_musicxml" accept=".xml,.musicxml"
                                   class="block w-full text-gray-700 border border-gray-300 rounded py-2 px-3">
                            @error('fichier_musicxml')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PDF --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="fichier_pdf">
                                Fichier PDF (.pdf)
                            </label>
                            <input type="file" name="fichier_pdf" id="fichier_pdf" accept=".pdf"
                                   class="block w-full text-gray-700 border border-gray-300 rounded py-2 px-3">
                            @error('fichier_pdf')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Boutons --}}
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('partitions.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">Annuler</a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow-lg">
                                Enregistrer la partition
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
