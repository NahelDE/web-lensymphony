@props(['partition' => $partition])

<div class="block bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 h-full">

    <div class="p-5 flex flex-col h-full">

        {{-- 1. NOM DE LA PARTITION ET CATEGORIE (en badge) --}}
        <div class="flex justify-between items-start mb-2">
            <h3 class="text-xl font-extrabold text-indigo-700 dark:text-indigo-400 leading-tight flex-grow pr-2">
                {{ $partition->nom }}
            </h3>
            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full dark:bg-blue-900 dark:text-blue-300 whitespace-nowrap">
                {{ $partition->categorie }}
            </span>
        </div>

        {{-- 2. DESCRIPTION COURTE (Simplifiée et retirée si vide) --}}
        @if ($partition->description)
            <div class="mb-4 text-gray-600 dark:text-gray-400 text-sm italic line-clamp-2">
                {{ Str::limit($partition->description, 80) }}
            </div>
        @endif


        {{-- 3. INFORMATIONS CLÉS --}}
        <div class="text-sm text-gray-600 dark:text-gray-300 mb-4 space-y-2 flex-grow">

            {{-- COMPOSITEUR --}}
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="font-semibold text-gray-700 dark:text-gray-100 mr-1">Compositeur :</span>
                {{ $partition->createur->name ?? $partition->createur->nom ?? 'Inconnu' }}
            </div>

            {{-- DATE D'AJOUT --}}
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="font-semibold text-gray-700 dark:text-gray-100 mr-1">Ajoutée le :</span>
                {{ $partition->created_at->format('d M Y') }}
            </div>

        </div>
    </div>
</div>
