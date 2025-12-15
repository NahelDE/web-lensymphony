@extends('components.layouts.app')

@section('title', 'Contact')

@section('content')
    <h2 class="text-2xl font-bold mb-6">
        Contact
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-card title="Formulaire de contact">
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Nom
                    </label>
                    <input type="text"
                           class="w-full border rounded-md p-2 bg-gray-300 text-gray-700"
                           placeholder="Votre nom">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Adresse e-mail
                    </label>
                    <input type="email"
                           class="w-full border rounded-md p-2 bg-gray-300 text-gray-700"
                           placeholder="exemple@email.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Message
                    </label>
                    <textarea rows="4"
                              class="w-full border rounded-md p-2 bg-gray-300 text-gray-700"
                              placeholder="Votre message..."></textarea>
                </div>

                <button type="submit"
                        class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                    Envoyer
                </button>
            </form>
        </x-card>
    </div>
@endsection
