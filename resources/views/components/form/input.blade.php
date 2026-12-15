@props([
    'name',
    'type',
    'placeholder',
    'value' => old($name)
])

<input
    class="font-medium shadow appearance-none border-2 border-gris_pale rounded-sm w-full py-2 px-3 text-noir leading-tight focus:outline-none focus:shadow-outline"
    name="{{ $name }}"
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    value="{{ $value }}">
