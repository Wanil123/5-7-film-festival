<button id="dropdownMenuIconButton" data-dropdown-toggle="dropdownDots" class="inline-flex items-center p-2 text-sm font-medium text-center" type="button">
    <a href="#" class="flex items-center p-2 bg-noir text-white rounded-full border-4 border-noir hover:bg-transparent hover:text-noir transition duration-100 ease-linear">
        <span class="material-symbols-rounded text-5xl">
            face
        </span>
    </a>
</button>

<!-- Dropdown menu -->
<div id="dropdownDots" class="z-10 hidden bg-noir divide-y divide-gray-100 w-full h-screen">
    <ul class="text-start space-y-8 text-4xl mt-20 text-blanc" aria-labelledby="dropdownMenuIconButton">

        @if(Auth::user()->role_id == 2)
        <li>
            <a href="{{ route('admin.movies') }}"
            class="block px-4 py-2 text-start">Voir les films</a>
        </li>
        <li>
            <a href="{{ route('admin.news') }}"
            class="block px-4 py-2 text-start">Voir les actualités</a>
        </li>
        <li>
            <a href="{{ route('admin.users') }}"
                class="block px-4 py-2 text-start">Voir les membres</a>
        </li>
        @elseif(Auth::user()->role_id == 1)
        <li>
            <a href="{{ route('client') }}"
                class="block px-4 py-2 text-start">Mon compte</a>
        </li>

        @endif
        <li class="px-4 py-2">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <input class="hover:cursor-pointer text-4xl" type="submit" value="Se déconnecter">
            </form>
        </li>
    </ul>
</div>

