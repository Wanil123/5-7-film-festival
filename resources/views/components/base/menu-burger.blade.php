<nav id="mobileNav" class="qodef-mobile-nav fixed top-0 right-0 w-full h-screen bg-blanc z-[1000]">
    <div class="flex flex-col h-full justify-between p-4">

        {{-- TOP MENU --}}
        <div class="flex flex-row justify-between items-center w-full">
            <x-logo.noir />

            <div class="flex flex-row items-center space-x-3">
                @if (Auth::check())
                    <x-admin.admin-btn />
                @endif

                <div class="md:hidden mobile-menu-icon cursor-pointer qodef-mobile-menu-opener" id="closeMenu">
                    <x-link.icon>
                        close
                    </x-link.icon>
                </div>
            </div>
        </div>

        {{-- LIENS --}}
        <div>
            <ul class="text-start space-y-8 text-4xl">

                {{-- ACCUEIL --}}
                <li><a href="{{ route('index') }}">Accueil</a></li>

                @if (Route::currentRouteName() == 'connexion')
                    <li><a href="{{ route('registering') }}">Inscription</a></li>
                @elseif (Route::currentRouteName() == 'registering')
                    <li><a href="{{ route('connexion') }}">Connexion</a></li>
                @elseif (Auth::check())
                    <li><a href="{{ route('news.index') }}">Actualités</a></li>
                    <li><a href="{{ route('festival.index') }}">Festival</a></li>
                    <li><a href="{{ route('programmation.index') }}">Horaire</a></li>
                    <li><a href="{{ route('packages.index') }}">Forfaits</a></li>
                @else
                    <li><a href="{{ route('news.index') }}">Actualités</a></li>
                    <li><a href="{{ route('festival.index') }}">Festival</a></li>
                    <li><a href="{{ route('programmation.index') }}">Horaire</a></li>
                    <li><a href="{{ route('packages.index') }}">Forfaits</a></li>
                    <li><a href="{{ route('connexion') }}">Connexion</a></li>
                @endif
            </ul>
        </div>

        {{-- RÉSEAUX SOCIAUX --}}
        <div class="flex justify-around items-center">
            <a href="https://www.facebook.com" target="_blank">
                <img src="{{ asset('images/medias/facebook.svg') }}" alt="Facebook" class="h-10">
            </a>
            <a href="https://www.instagram.com" target="_blank">
                <img src="{{ asset('images/medias/instagram.svg') }}" alt="Instagram" class="h-10">
            </a>
            <a href="https://www.twitter.com" target="_blank">
                <img src="{{ asset('images/medias/twitter.svg') }}" alt="Twitter" class="h-10">
            </a>
            <a href="https://www.tiktok.com" target="_blank">
                <img src="{{ asset('images/medias/tiktok.svg') }}" alt="TikTok" class="h-10">
            </a>
        </div>

    </div>
</nav>
