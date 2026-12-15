@props([
    'name',
    'type',
    'placeholder',
    'value' => old($name),
    'autocomplete' => null,
])

<input
    class="font-medium shadow appearance-none border-2 border-gris_pale rounded-sm w-full py-2 px-3 text-noir leading-tight focus:outline-none focus:shadow-outline {{ $type === 'hidden' ? 'hidden' : '' }}"
    name="{{ $name }}"
    type="{{ $type }}"
    @if ($type !== 'hidden') placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}" @endif
    @if ($type === 'file') accept="image/jpeg,image/png,image/webp" @endif
    @if (!empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
    value="{{ $value }}">
