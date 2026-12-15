<li>
    <form class="text-xl font-bold hover:opacity-70" action="{{ route('logout') }}" method="POST">
        @csrf
        <div class="flex items-center gap-3 hover:cursor-pointer">
            <span class="material-symbols-rounded">
                logout
            </span>
            <input class="hover:cursor-pointer" type="submit" value="Se déconnecter">
        </div>
    </form>
</li>
