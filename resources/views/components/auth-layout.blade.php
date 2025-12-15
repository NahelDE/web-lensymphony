<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Connexion - LenSymphony' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-md bg-white rounded-lg shadow-md overflow-hidden">
    <div class="bg-indigo-600 p-4 text-center">
        <h1 class="text-white text-2xl font-bold">LenSymphony</h1>
        <p class="text-indigo-200 text-sm">Espace Membre</p>
    </div>

    <div class="p-8">
        {{ $slot }}
    </div>

    <div class="bg-gray-50 p-4 text-center text-xs text-gray-500">
        &copy; 2025 LenSymphony-Web - IUT de Lens
    </div>
</div>

</body>
</html>
