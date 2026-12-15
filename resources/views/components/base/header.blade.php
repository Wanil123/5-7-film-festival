<header class="sticky top-0 z-40 flex flex-row justify-between items-center m-auto p-4 max-w-[1600px] lg:px-10 bg-blanc/90 backdrop-blur border-b border-gris_pale/70 qodef-mobile-header">

    {{-- LOGO --}}
    @if (Route::currentRouteName() == 'registering' || Route::currentRouteName() == 'connexion')
        <nav>
            <x-logo.couleur />
        </nav>
    @else
        <nav>
            <x-logo.noir />
        </nav>
    @endif

    {{-- ICONE MENU MOBILE --}}
    <div class="md:hidden mobile-menu-icon cursor-pointer qodef-mobile-menu-opener" id="menuToggle">
        <x-link.icon>
            menu
        </x-link.icon>
    </div>

    {{-- MENU DESKTOP --}}
    <nav class="hidden md:block desktop-menu">
        <ul class="flex items-center space-x-10">

            <x-link.nav route="{{ route('index') }}">
                Accueil
            </x-link.nav>

            @if (Route::currentRouteName() == 'connexion')
                <x-link.nav route="{{ route('registering') }}">
                    Inscription
                </x-link.nav>
            @elseif (Route::currentRouteName() == 'registering')
                <x-link.nav route="{{ route('connexion') }}">
                    Connexion
                </x-link.nav>
            @else
                <x-link.nav route="{{ route('news.index') }}">
                    Actualités
                </x-link.nav>

                <x-link.nav route="{{ route('festival.index') }}">
                    Festival
                </x-link.nav>

                <x-link.nav route="{{ route('programmation.index') }}">
                    Horaire
                </x-link.nav>

                <x-link.nav route="{{ route('packages.index') }}">
                    Forfaits
                </x-link.nav>
            @endif

            {{-- ICONE CONNEXION/INSCRIPTION --}}
            @if (Route::currentRouteName() !== 'registering' && Route::currentRouteName() !== 'connexion')
                <li>
                    @auth
                        <a href="{{ auth()->user()->can('admin') ? route('admin.users') : route('client') }}"
                            aria-label="Mon compte"
                            class="flex items-center p-2 bg-noir text-white rounded-full border-4 border-noir hover:bg-transparent hover:text-noir transition duration-100 ease-linear">
                            <span class="material-symbols-rounded text-5xl" aria-hidden="true">face</span>
                        </a>
                    @else
                        <a href="{{ route('connexion') }}"
                            aria-label="Connexion"
                            class="flex items-center p-2 bg-noir text-white rounded-full border-4 border-noir hover:bg-transparent hover:text-noir transition duration-100 ease-linear">
                            <span class="material-symbols-rounded text-5xl" aria-hidden="true">face</span>
                        </a>
                    @endauth
                </li>
            @endif

        </ul>
    </nav>
</header>

{{-- MENU MOBILE PANEL --}}
<x-base.menu-burger />
