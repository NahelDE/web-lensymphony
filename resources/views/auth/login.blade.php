<x-layouts.auth>

    <x-slot name="title">
        Connexion au compte
    </x-slot>

    <form method="POST" action="/login">
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
            Se connecter
        </button>

        <div class="mt-4 text-center">
            <a href="{{ route('register') }}" class="text-indigo-600 hover:underline text-sm">Pas de compte ? S'inscrire</a>
        </div>
    </form>
</x-auth-layout>
