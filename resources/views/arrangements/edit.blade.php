<x-layouts.app title="Modifier un arrangement">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier l'arrangement : {{ $arrangement->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Erreurs --}}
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

                    <form action="{{ route('arrangements.update', $arrangement) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nom --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="nom">Nom de l'arrangement</label>
                            <input type="text" name="nom" id="nom" required
                                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                   value="{{ old('nom', $arrangement->nom) }}">
                        </div>

                        {{-- Description --}}
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description (optionnel)</label>
                            <textarea name="description" id="description" rows="4"
                                      class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $arrangement->description) }}</textarea>
                        </div>

                        {{-- Fichier audio --}}
                        <div class="mb-8">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="fichier_audio">
                                Remplacer le fichier audio (optionnel)
                            </label>
                            @if($arrangement->fichier_audio)
                                <p class="text-sm text-gray-500 mb-2">
                                    Fichier actuel : <span class="font-mono text-indigo-600">{{ basename($arrangement->fichier_audio) }}</span>
                                </p>
                            @endif
                            <input type="file" name="fichier_audio" id="fichier_audio" accept=".mp3,.wav,.ogg"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                        </div>

                        {{-- Boutons --}}
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('partitions.show', $arrangement->partition) }}" class="text-gray-600 hover:text-gray-900 font-medium">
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
