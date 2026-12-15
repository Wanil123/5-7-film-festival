<header class="bg-noir flex flex-row lg:flex-col justify-between items-center max-w-[1024px] lg:h-screen lg:w-96 m-auto lg:m-0 p-4 lg:p-12">

    {{-- Logo --}}
    <nav>
        <x-logo.blanc />
    </nav>

    {{-- ICONE MENU MOBILE --}}
    <div class="lg:hidden mobile-menu-icon cursor-pointer qodef-mobile-menu-opener" id="menuToggle">
        <x-link.icon colorText="noir" bgColor="blanc">
            menu
        </x-link.icon>
    </div>

    {{-- MENU DESKTOP --}}
    <nav class="hidden lg:block desktop-menu">
        <ul class="flex lg:flex-col text-blanc space-y-4">
            <x-link.nav route="{{ route('admin.users') }}" isFooter="true">
                Membres
            </x-link.nav>

            <x-link.nav route="{{ route('admin.movies') }}" isFooter="true">
                Films
            </x-link.nav>

            <x-link.nav route="{{ route('programmation.index') }}" isFooter="true">
                Horaire
            </x-link.nav>

            <x-link.nav route="{{ route('admin.news') }}" isFooter="true">
                Actualités
            </x-link.nav>
        </ul>
    </nav>

    <nav class="hidden lg:block desktop-menu">
        <ul class="flex lg:flex-col text-blanc space-y-4">
            <x-link.home />

            <x-form.logout />
        </ul>
    </nav>
</header>

{{-- MENU MOBILE PANEL --}}
<x-base.menu-burger />
