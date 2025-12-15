<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($title ?? 'Authentification') . ' - LenSymphony' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            {{ $title ?? "Authentification" }}
        </h1>
        <p class="text-gray-500 mt-1">
            {{ $subtitle ?? "Veuillez entrer vos informations pour continuer." }}
        </p>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-xl border border-gray-200">
        {{ $slot }}
    </div>

    <div class="mt-4 text-center text-sm">
        <a href="/" class="text-blue-500 hover:text-blue-700">
            ← Retour à l'accueil
        </a>
    </div>
</div>

</body>
</html>
