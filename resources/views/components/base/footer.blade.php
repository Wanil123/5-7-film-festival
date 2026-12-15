<footer class="flex flex-col items-center">

    <section class="w-full py-20 lg:py-36">
        <div class="flex flex-col items-center text-center justify-between max-w-[1280px] space-y-8 m-auto lg:flex-row lg:text-start lg:px-4 lg:items-end xl:px-0">

            {{-- NAVIGATION --}}
            <div class="space-y-4">
                <nav class="space-y-2">
                    <x-text.h2>
                        Navigation
                    </x-text.h2>

                    <ul class="space-y-1">
                        <x-link.nav route="{{ route('index') }}" isFooter="true">
                            Accueil
                        </x-link.nav>

                        <x-link.nav route="{{ route('news.index') }}" isFooter="true">
                            Actualités
                        </x-link.nav>

                        <x-link.nav route="{{ route('festival.index') }}" isFooter="true">
                            Festival
                        </x-link.nav>

                        <x-link.nav route="{{ route('programmation.index') }}" isFooter="true">
                            Horaire
                        </x-link.nav>

                        <x-link.nav route="{{ route('packages.index') }}" isFooter="true">
                            Forfaits
                        </x-link.nav>
                    </ul>
                </nav>

                {{-- NAVIGATION COMPTE --}}
                <nav class="space-y-2">
                    <x-text.h2>
                        Compte
                    </x-text.h2>

                    <ul class="space-y-1">
                        <x-link.nav route="{{ route('connexion') }}" isFooter="true">
                            Connexion
                        </x-link.nav>

                        <x-link.nav route="{{ route('registering') }}" isFooter="true">
                            Inscription
                        </x-link.nav>
                    </ul>
                </nav>
            </div>

            {{-- MÉDIAS ET LOGO --}}
            <div class="flex flex-col items-center lg:items-end space-y-8">
                <div class="flex flex-row items-center space-x-4 lg:flex-row">
                    <x-base.medias />
                </div>

                <div>
                    <x-logo.noir />
                </div>
            </div>

        </div>
    </section>

    {{-- SECTION CRÉDIT --}}
    <section class="w-full p-2 bg-noir text-blanc">
        <div class="flex flex-col items-center justify-between max-w-[1280px] m-auto space-y-2 sm:flex-row sm:-space-y-0">
            <div>
                <p>&copy; 2024 | 5:7 Festival de films</p>
            </div>

            {{-- ÉQUIPE --}}
            <div class="relative group flex items-center">
                <div class="hidden lg:block absolute text-center bg-noir w-[100px] group-hover:hidden">
                    Crédits
                </div>

                <div class="p-2">
                    <a href="https://github.com/LaylaTamblini/LABEST_projet_web_2" target="_blank">
                        <img src="{{ asset('images/logo/labest.webp') }}" alt="Logo LaBEST Équipe" class="w-20">
                    </a>
                </div>
            </div>
        </div>
    </section>


</footer>
