<x-layout>

    <x-base.header />

    <main>

        <section>
            <x-section.hero />
        </section>

        <section class="bg-blanc" id="programmation">
            <x-section.programmation :genres="$genres" />
        </section>

        <section class="bg-noir">
            <x-section.forfaits :packages="$packages" />
        </section>

        <section class="bg-white">
            <x-section.festival />
        </section>

        <section class="bg-blanc">
            <x-section.actualites :news="$news" />
        </section>

        <section class="bg-noir text-blanc" id="contact">
            <x-section.contact />
        </section>

        <section class="bg-white">
            <x-section.partenaires />
        </section>

    </main>

    <x-base.footer />

</x-layout>
