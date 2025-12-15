<div class="border rounded-lg shadow-md p-4 bg-white">
    <h3 class="text-lg font-semibold mb-2">
        {{ $nom }}
    </h3>

    <p class="text-gray-700">
        <strong>Catégorie :</strong> {{ $categorie }}
    </p>

    <p class="text-gray-700">
        <strong>Créateur :</strong> {{ $createur }}
    </p>

    @isset($footer)
        <div class="text-sm text-gray-500 mt-3">
            {{ $footer }}
        </div>
    @endisset
</div>
