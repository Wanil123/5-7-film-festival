@props([
    'route',
])

<a href="{{ $route }}" class="group flex justify-center items-center text-lg">
    <span class="underline">
        {{ $slot }}
    </span>

    {{-- ICONE --}}
    <span class="material-symbols-rounded transition delay-75 text-sm group-hover:translate-x-3">
        chevron_right
    </span>
</a>
