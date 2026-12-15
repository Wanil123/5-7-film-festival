@props([
    'route' => '#',
    'colorText' => 'blanc',
    'bgColor' => 'noir'
])

<a href={{ $route }}
    class="flex items-center p-2 bg-{{ $bgColor }} text-{{ $colorText }} rounded-full border-4 border-{{ $bgColor }} hover:bg-transparent hover:text-{{ $bgColor }} transition duration-100 ease-linear">
    <span class="material-symbols-rounded text-5xl">
        {{ $slot }}
    </span>
</a>
