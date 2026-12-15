<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-admin.header  />
        <x-admin.films.tableau-create :genres="$genres"/>
    </main>
</x-layout>
