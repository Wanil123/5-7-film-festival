<x-layout>

    <x-base.header />

    <main>
        <x-page.header titre="Festival" soustitre="Une célébration des genres cinématographiques" />

        <section class="min-h-screen bg-blanc">

            <div class="max-w-[1600px] px-4 py-28 mx-auto">
                {{-- BREADCRUMB --}}
                <nav class="text-xl mb-20">
                    <a href="{{ route('index') }}" class="text-gray-400 hover:text-noir transition-all duration-150 ease-linear ">Accueil</a>
                    <span class="mx-1">&gt;</span>
                    <span>Festival</span>
                </nav>

                {{-- IDENTITÉ --}}
                <div class="xl:flex xl:flex-row xl:items-center xl:justify-between">
                    <div class="space-y-3">
                        <x-text.h2>
                            Notre identité
                        </x-text.h2>

                        <x-text.paragraphe>
                            Le Festival de Films 5:7 est un événement annuel qui célèbre la diversité du cinéma à travers des projections variées. Ce festival met en lumière des œuvres de réalisateurs émergents et reconnus, couvrant des genres allant de la comédie au drame, en passant par le documentaire et le film expérimental.
                        </x-text.paragraphe>

                        <x-text.paragraphe>
                            En offrant une programmation éclectique et inclusive, le festival vise à créer un espace de partage, d'émotion et de réflexion pour tous les spectateurs. Chaque projection est une invitation à découvrir de nouvelles perspectives à travers l'art du cinéma.
                        </x-text.paragraphe>
                    </div>

                    {{-- <div class="mt-20 max-w-[700px] xl:mt-0 mx-auto">
                        <img src="{{ asset('images/logo/logo_couleurs_v2.webp') }}" alt="" class="">
                    </div> --}}
                </div>

            </div>

            {{-- LA MISSION --}}
            <div class="bg-noir text-white">
                <div class="max-w-[1600px] px-4 py-28 space-y-3 mx-auto">
                    <x-text.h2>
                        Notre mission
                    </x-text.h2>

                    <x-text.paragraphe color="text-blanc">
                        Le Festival de Films 5:7 a pour mission de promouvoir la diversité culturelle et artistique à travers des films provenant de tous horizons. Nous cherchons à créer un dialogue entre les cultures en projetant des films qui interrogent, émeuvent et divertissent.
                    </x-text.paragraphe>

                    <x-text.paragraphe color="text-blanc">
                        Notre objectif est d’offrir un espace où les spectateurs peuvent échanger avec les créateurs et découvrir des œuvres qui reflètent la société actuelle. Le festival soutient également les jeunes talents en mettant en avant des premières réalisations et des productions indépendantes.
                    </x-text.paragraphe>
                </div>
            </div>

            {{-- CALL TO ACTION --}}
            <div class="flex flex-col items-center py-20">
                <x-link.call-to-action route="{{ route('index') }}">
                    Retour à la page d'accueil
                </x-link.call-to-action>
            </div>
        </section>

    </main>

    <section class="bg-white">
        <x-section.partenaires />
    </section>

    <x-base.footer />

</x-layout>
