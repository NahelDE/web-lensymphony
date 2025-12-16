<x-layouts.app>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon Profil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-2xl font-bold">{{ $user->name }}</h3>
                            <p class="text-gray-500">{{ $user->email }}</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 mt-2">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        {{-- Avatar (optionnel, affichage d'une lettrine si pas d'image) --}}
                        <div class="h-20 w-20 rounded-full bg-indigo-500 flex items-center justify-center text-white text-3xl font-bold uppercase">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-6">
                        <dl class="divide-y divide-gray-200">
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Date d'inscription</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    {{ \Carbon\Carbon::parse($user->date_creation)->format('d/m/Y') }}
                                </dd>
                            </div>

                            {{-- Afficher uniquement si l'utilisateur a créé des partitions --}}
                            <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                                <dt class="text-sm font-medium text-gray-500">Contributions</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                                    Cet utilisateur a partagé {{ $user->partitions->count() ?? 0 }} partition(s).
                                </dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex justify-end gap-4">
                        <a href="{{ route('partitions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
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
