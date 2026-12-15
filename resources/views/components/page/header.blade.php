@props([
    'titre',
    'soustitre'
])

<header class="hero flex flex-col justify-center items-center py-28 text-center">
    <x-page.h1>
        {{ $titre }}
    </x-page.h1>

    <x-page.soustitre>
        {{ $soustitre }}
    </x-page.soustitre>
</header>
