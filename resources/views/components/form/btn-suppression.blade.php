@props([
    "route",
    "id"
])

<form action="{{ route($route) }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{$id}}">
    <button type="submit"
        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-3 rounded">
        <span class="material-symbols-rounded">
            close
            </span>
    </button>
</form>
