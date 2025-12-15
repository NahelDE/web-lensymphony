@props(['partition'])

<div class=" rounded-lg shadow-md overflow-hidden hover:shadow-gray-500 transition-shadow duration-300 bg-gray-300">
    <div class="p-6 flex flex-col justify-between h-full">
        <div class="flex justify-between items-start mb-3">
            <h3 class="text-xl font-bold text-gray-800 flex-1">
                {{ $partition->nom }}
            </h3>
        </div>
    </div>
</div>
