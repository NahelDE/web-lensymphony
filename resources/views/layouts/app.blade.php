<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
{{--
    <title>@yield('title', 'LenSymphony')</title>
--}}
    <title> {{ $title ?? "page" }} </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-blue-100">

<x-header />
<x-navbar />

<main class="flex-grow container mx-auto px-6 py-8">
    @yield('content') {{-- mettre slot à la place du yield --}}
</main>

<x-footer />

</body>
</html>
