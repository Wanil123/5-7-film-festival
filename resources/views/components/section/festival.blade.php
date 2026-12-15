<div class="flex flex-col justify-center max-w-[1600px] min-h-screen m-auto px-4 py-28 space-y-10">

    <div class="flex flex-row items-center justify-center">

        <div class="space-y-10">
            <div class="max-w-[700px]">
                <x-text.h2>
                    Célébrer et explorer le cinéma sous tous ses angles
                </x-text.h2>
            </div>

            <div class="max-w-[600px] space-y-2">
                <x-text.paragraphe>
                    Au 5:7 Festival de films, nous célébrons les cinq genres incontournables du 7e art. Notre idée est née d'une envie de réunir les cinéphiles autour des grandes catégories cinématographiques que sont le <span class="font-extrabold">drame</span>, la <span class="font-extrabold">comédie</span>, l'<span class="font-extrabold">action</span>, la <span class="font-extrabold">science-fiction</span>, et l'<span class="font-extrabold">horreur</span>.
                </x-text.paragraphe>

                <x-text.paragraphe>
                    Chaque jour du festival est une immersion dans l’un de ces genres, offrant une sélection de films qui capturent l’essence et la diversité du cinéma.
                </x-text.paragraphe>
            </div>

            {{-- CALL TO ACTION --}}
            <x-link.call-to-action route="{{ route('festival.index') }}">
                En savoir plus sur le festival
            </x-link.call-to-action>
        </div>

        <div class="hidden xl:block">
            <img src="{{ asset('images/logo/logo_icon.webp') }}" alt="Logo du 5:7e festival de films" class="min-w-[200px]">
        </div>

    </div>
</div>

