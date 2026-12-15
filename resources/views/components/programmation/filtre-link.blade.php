@props([
    'color' => "noir",
    'actif' => false,
    'route' => "#",
])

<a href="{{ $route }}" class="px-6 py-3 rounded-full text-xl transition delay-50 ease-linear hover:text-white
    {{ $actif ? 'bg-'.$color.' text-white' : 'bg-white hover:bg-'.$color}}">

    {{ $slot }}

</a>
