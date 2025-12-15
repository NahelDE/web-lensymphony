<x-auth-layout title="Se connecter">
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" required autofocus class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-indigo-300">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-indigo-300">
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700 transition duration-200">
            Se connecter
        </button>

        <div class="mt-4 text-center">
            <a href="{{ route('register') }}" class="text-indigo-600 hover:underline text-sm">Pas de compte ? S'inscrire</a>
        </div>
    </form>
</x-auth-layout>
