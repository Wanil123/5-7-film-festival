@props([
    "route",
    "id"
])

<form action="{{ route($route) }}" method="POST" onsubmit="return confirm('Supprimer cet élément ?')">
    @csrf
    <input type="hidden" name="id" value="{{ $id }}">
    <button type="submit" aria-label="Supprimer"
        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-3 rounded">
        <span class="material-symbols-rounded" aria-hidden="true">close</span>
    </button>
</form>
