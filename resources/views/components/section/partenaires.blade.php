<div class="flex flex-col items-center py-36 px-4 max-w-[1600px] mx-auto">

    <header class="text-center max-w-[300px] lg:max-w-full m-auto mb-10">
        <x-text.h2>
            Merci à nos partenaires
        </x-text.h2>
    </header>

    {{-- PARTENAIRES --}}
    <div class="grid gap-x-14 items-center justify-center sm:grid-cols-2 lg:grid-cols-3 lg:gap-x-24">

        <a href="https://a24films.com/" target="_blank" class="group mb-10 lg:mb-0 flex justify-center">
            <img src="{{ asset('images/partenaires/a24_logo.png') }}" alt="Logo A24 Films"
                class="transition delay-50 ease-linear w-32 group-hover:scale-110">
        </a>

        <a href="https://loteries.lotoquebec.com/fr/accueil" target="_blank" class="group flex justify-center">
            <img src="{{ asset('images/partenaires/lq_logo.png') }}" alt="Logo Loto Québec"
                class="transition delay-50 ease-linear w-48 group-hover:scale-110">
        </a>

        <a href="https://montreal.ca/" target="_blank" class="group flex justify-center">
            <img src="{{ asset('images/partenaires/montreal_logo.png') }}" alt="Logo Ville de Montréal"
                class="transition delay-50 ease-linear w-48 group-hover:scale-110">
        </a>

        <a href="https://www.netflix.com/ca-fr/" target="_blank" class="group flex justify-center">
            <img src="{{ asset('images/partenaires/netflix_logo.png') }}" alt="Logo Netflix"
                class="transition delay-50 ease-linear w-48 group-hover:scale-110">
        </a>

        <a href="https://abonnement.superecran.com/" target="_blank" class="group mt-5 lg:mt-0 flex justify-center">
            <img src="{{ asset('images/partenaires/superecran_logo.png') }}" alt="Logo Super Écran"
                class="transition delay-50 ease-linear w-36 group-hover:scale-110">
        </a>

    </div>
</div>
