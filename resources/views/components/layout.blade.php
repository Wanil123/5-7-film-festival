<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>5:7 | Festival de films</title>
    <!-- GOOGLE -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Karla:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <!-- LOCAL -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- FAVICON -->
    <link rel="icon" href="{{ asset('images/logo/logo_icon.webp') }}">
</head>

<body class="font-karla tracking-tighter bg-blanc text-noir relative">

    {{-- MESSAGE UTILISATEUR --}}
    @if (session('succes'))
    <x-message.succes />
    @endif

    @if (session('error'))
        <x-message.error-input />
    @endif

    {{ $slot }}

    <video autoplay muted loop id="bg" class="fixed top-0 left-0 w-screen h-screen object-cover -z-10">
        <source src="{{ asset('video/background_video.mp4') }}" type="video/mp4">
    </video>

    <script src="{{ asset('js/menu.js') }}"></script>
    <script src="../path/to/flowbite/dist/flowbite.min.js"></script>

</body>

</html>
