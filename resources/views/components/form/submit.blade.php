@props([
    'value',
    'colorText' => 'text-blanc',
    'colorBg' => 'bg-noir',
])

<input class="{{ $colorText }} font-medium shadow appearance-none {{ $colorBg }} rounded-full w-full py-4 px-3 leading-tight focus:outline-none focus:shadow-outline cursor-pointer transition-transform duration-200 ease-in-out transform hover:scale-95"
    type="submit"
    value="{{ $value }}">
