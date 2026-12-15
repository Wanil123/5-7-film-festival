<div class="flex flex-col gap-4 text-xl text-noir">
    @if (Auth::user()->role_id == 2)
        <a href="{{ route('admin.users') }}">Administration</a>
    @else
        <a href="{{ route('client') }}">Mon compte</a>
    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="text-xl">Se déconnecter</button>
    </form>
</div>
