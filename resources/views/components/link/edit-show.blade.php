@props([
    "route",
    "id"
])

<a class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-3 rounded" href="{{ route($route, ['id' => $id] )}}">
    <span class="material-symbols-rounded">
        edit
    </span>
</a>

