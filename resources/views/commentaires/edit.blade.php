<x-layouts.app title="Modifier le commentaire">
    <div class="max-w-2xl mx-auto py-12">
        <div class="bg-white dark:bg-gray-100 p-6 rounded shadow">
            <h1 class="text-2xl font-bold mb-4">Modifier votre commentaire</h1>

            <form action="{{ route('commentaires.update', $commentaire) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-800">Titre</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre', $commentaire->titre) }}"
                           class="border p-2 w-full rounded" required>
                </div>

                <div class="mb-4">
                    <label for="contenu" class="block text-sm font-medium text-gray-700 dark:text-gray-800">Contenu</label>
                    <textarea name="contenu" id="contenu" rows="4"
                              class="border p-2 w-full rounded" required>{{ old('contenu', $commentaire->contenu) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="note" class="block text-sm font-medium text-gray-700 dark:text-gray-800">Note /5</label>
                    <input type="number" name="note" id="note" value="{{ old('note', $commentaire->note) }}"
                           min="0" max="5" step="0.1" class="border p-2 rounded w-24" required>
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ url()->previous() }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Annuler</a>
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
