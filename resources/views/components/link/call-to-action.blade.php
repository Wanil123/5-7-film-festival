@props([
    'route' => '#'
])

<a href="{{ $route }}" class="flex items-center justify-center px-10 py-6 w-54 w-fit font-medium text-md text-center rounded-full bg-noir text-white border-4 border-noir sm:text-xl lg:hover:font-bold lg:hover:-rotate-1 lg:hover:scale-110 hover:bg-transparent hover:text-noir transition ease-out duration-200">
    {{ $slot }}
</a>
