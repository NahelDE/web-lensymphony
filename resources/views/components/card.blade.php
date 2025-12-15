@props(['title'])

<div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100 dark:border-gray-700 p-6 flex flex-col h-full">

    <h3 class="text-xl font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">
        {{ $title }}
    </h3>

    <div class="text-gray-700 dark:text-gray-300 flex-grow">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
            {{ $footer }}
        </div>
    @endisset
</div>
