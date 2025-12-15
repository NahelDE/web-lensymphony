@props(['partition'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 dark:bg-gray-800">
    <div class="p-6 flex flex-col justify-between h-full">
        <div class="flex justify-between items-start mb-3">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white flex-1">
                {{ $partition->nom }}
            </h3>
        </div>
    </div>
</div>
