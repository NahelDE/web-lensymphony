<x-layouts.auth>

    <x-slot name="title">
        Connexion au compte
    </x-slot>

    <form method="POST" action="/login">
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
            Se connecter
        </button>
    </form>

</x-layouts.auth>
