<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="5:7, festival de films à Laval. Cinq genres, cinq jours.">
    <title>5:7 | Festival de films</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('images/logo/logo_icon.webp') }}">
</head>

<body class="font-karla tracking-tight bg-blanc text-noir">

    <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-blanc focus:px-3 focus:py-2">
        Aller au contenu
    </a>

    @if (session('succes'))
        <x-message.succes />
    @endif

    @if (session('erreur'))
        <x-message.error />
    @endif

    <div id="contenu">
        {{ $slot }}
    </div>

    <script src="{{ asset('js/menu.js') }}"></script>

</body>

</html>
