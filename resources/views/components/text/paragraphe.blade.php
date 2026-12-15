@props([
    'color' => "text-gray-600",
])


<p class="text-md {{ $color }} lg:text-lg">
    {{ $slot }}
</p>
