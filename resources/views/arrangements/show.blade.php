<x-layouts.app title="Arrangement : {{ $arrangement->nom }}">

<div class="max-w-4xl mx-auto p-6">
    <div class="bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-2">{{ $arrangement->nom }}</h1>
        <p class="text-sm text-gray-600 mb-4">Créé par {{ optional($arrangement->arrangeur)->name ?? 'Inconnu' }} le {{ optional($arrangement->created_at)->format('d/m/Y') }}</p>

        <div class="mb-4">
            <h3 class="font-semibold">Description</h3>
            <p class="text-gray-700">{{ $arrangement->description ?? 'Pas de description' }}</p>
        </div>

        <div class="mb-4" id="audio-container">
            <h3 class="font-semibold">Fichier audio</h3>
            @if($arrangement->fichier_audio)
                <audio controls class="w-full">
                    <source src="{{ asset('storage/' . $arrangement->fichier_audio) }}" type="audio/wav">
                    Votre navigateur ne supporte pas la balise audio.
                </audio>
            @else
                <p class="text-yellow-600">Aucun fichier audio généré pour le moment.</p>
            @endif
        </div>

        <div class="mb-4">
            <h3 class="font-semibold">Générer le WAV (LenSymphony)</h3>
            @can('update', $arrangement)
                <form id="generate-form" action="{{ route('arrangements.generate', $arrangement) }}" method="POST" class="space-y-3">
                    @csrf

                    @if(isset($instrumentsList) && $instrumentsList->count())
                        <p class="text-sm text-gray-600">Sélectionnez les instruments à utiliser (maintenez Ctrl/Cmd pour multiple)</p>
                        <select name="instruments[]" id="instruments-select" multiple class="w-full border rounded p-2">
                            @foreach($instrumentsList as $inst)
                                <option value="{{ $inst->nom }}">{{ $inst->nom }}</option>
                            @endforeach
                        </select>
                    @else
                        <p class="text-sm text-gray-600">Aucun instrument configuré. Vous pouvez générer sans instrument ou configurer des instruments dans l'administration.</p>
                    @endif

                    <div class="flex space-x-2 items-center">
                        <button id="generate-btn" type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">Générer</button>
                        <div id="generate-spinner" class="hidden" aria-hidden="true">⏳ Génération en cours...</div>
                        <a href="{{ route('partitions.show', $arrangement->partition) }}" class="text-gray-600 hover:text-gray-900 px-4 py-2">Retour</a>
                    </div>
                </form>
            @endcan
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('generate-form');
    const btn = document.getElementById('generate-btn');
    const spinner = document.getElementById('generate-spinner');

    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        btn.setAttribute('disabled', 'disabled');
        spinner.classList.remove('hidden');

        const formData = new FormData(form);

        try {
            const resp = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
                },
                body: formData
            });

            const json = await resp.json();

            if (resp.ok && json.success) {
                // recharge la page pour afficher le lecteur audio (simple et fiable)
                window.location.reload();
            } else {
                alert('Erreur : ' + (json.message || 'Échec de la génération.'));
                btn.removeAttribute('disabled');
                spinner.classList.add('hidden');
            }
        } catch (err) {
            alert('Erreur réseau ou inattendue : ' + err.message);
            btn.removeAttribute('disabled');
            spinner.classList.add('hidden');
        }
    });
});
</script>
</x-layouts.app>
