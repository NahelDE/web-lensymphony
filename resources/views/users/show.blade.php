<x-layouts.app title="{{ Auth::user()->name }} - Profil">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon Profil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-2xl font-bold">{{ $user->name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 mt-2">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        {{-- Avatar (Conditionnel : Image ou Lettrine) - CORRIGÉ --}}
                        <div class="h-20 w-20 rounded-full overflow-hidden flex items-center justify-center border-4 border-white dark:border-gray-800 shadow-lg">
                            @if ($user->avatar)
                                {{-- CORRECTION DE L'URL : Utilisation de asset() pour garantir l'accès public --}}
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Photo de profil de {{ $user->name }}" class="object-cover h-full w-full">
                            @else
                                {{-- Sinon, afficher la lettrine --}}
                                <div class="h-full w-full bg-indigo-500 flex items-center justify-center text-white text-3xl font-bold uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <dl class="divide-y divide-gray-200 dark:divide-gray-700">
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date d'inscription</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 sm:col-span-2 sm:mt-0">
                                    {{ \Carbon\Carbon::parse($user->date_creation)->format('d/m/Y') }}
                                </dd>
                            </div>

                            {{-- Afficher uniquement si l'utilisateur a créé des partitions --}}
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contributions</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 sm:col-span-2 sm:mt-0">
                                    Cet utilisateur a partagé {{ $user->partitions->count() ?? 0 }} partition(s).
                                </dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex justify-end gap-4">
                        <a href="{{ route('partitions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                            Retour
                        </a>
                        <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            Modifier mes informations
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
