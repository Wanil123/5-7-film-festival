@props([
    'route',
    'isFooter' => false
])

<li class="relative group">

    {{-- VÉRIFICATION DE LA ROUTE ACTUELLE AVEC CELLE DU LIEN --}}
    @if (Route::currentRouteName() === Route::getRoutes()->match(app('request')->create($route))->getName())
        <span class="text-xl font-bold opacity-50">
            {{ $slot }}
        </span>
    @else
        <a href="{{ $route }}" class="text-xl font-bold">
            {{ $slot }}
        </a>

        {{-- SI LA NAV EST DANS LE FOOTER, PAS DE LIGNE EN DESSOUS DES LIENS EN HOVER --}}
        @if (!$isFooter)
            <span class="absolute left-0 bottom-[-5px] w-full h-[3px] bg-noir scale-x-0 group-hover:scale-x-100 transform transition-transform duration-300 ease-in-out"></span>
        @endif
    @endif
</li>
