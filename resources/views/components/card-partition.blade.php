@props(['partition'])

{{-- Lien complet pour rendre la carte cliquable (vers la page de détail) --}}
{{-- Assurez-vous d'avoir une route 'partitions.show' définie pour voir les détails --}}
<a href="{{ route('partitions.show', $partition->id) }}"
   class="block bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 h-full">

    <div class="p-5 flex flex-col h-full">

        {{-- 1. NOM DE LA PARTITION --}}
        <h3 class="text-xl font-extrabold text-indigo-700 dark:text-indigo-400 mb-2 leading-tight">
            {{ $partition->nom }}
        </h3>

        {{-- 2. INFORMATIONS DÉTAILLÉES --}}
        <div class="text-sm text-gray-600 dark:text-gray-300 mb-4 space-y-1 flex-grow">

            {{-- CRÉATEUR / COMPOSITEUR --}}
            <p class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="font-semibold text-gray-700 dark:text-gray-100">Compositeur :</span>
                {{-- La relation 'createur' est nécessaire ici. Nous supposons qu'elle est pré-chargée (eager loaded). --}}
                @if($partition->createur)
                    {{ $partition->createur->name ?? $partition->createur->nom }}
                @else
                    Auteur Inconnu
                @endif
            </p>

            {{-- CATÉGORIE / GENRE --}}
            <p class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v14M9 19c-3.866 0-7 3.134-7 7s3.134 7 7 7 7-3.134 7-7-3.134-7-7-7zM21 3c-3.866 0-7 3.134-7 7s3.134 7 7 7 7-3.134 7-7-3.134-7-7-7z"></path></svg>
                <span class="font-semibold text-gray-700 dark:text-gray-100">Genre :</span>
                {{ $partition->categorie }}
            </p>
        </div>

        {{-- 3. BOUTON / STATISTIQUES --}}
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
            <div class="text-xs text-gray-500 dark:text-gray-400 flex justify-between items-center">
                <span>
                    Ajouté le: {{ $partition->created_at->format('d/m/Y') }}
                </span>
                <span class="font-bold text-sm text-green-600 dark:text-green-400">
                    {{ $partition->arrangements->count() }} Arrangement(s)
                </span>
            </div>
        </div>
    </div>
</a>
