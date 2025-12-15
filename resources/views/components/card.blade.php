<div class="border rounded-lg shadow-md p-4 bg-white">
    <h3 class="text-lg font-semibold mb-2">
        {{ $title }}
    </h3>

    <div class="text-gray-700 mb-4">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="text-sm text-gray-500">
            {{ $footer }}
        </div>
    @endisset
</div>
