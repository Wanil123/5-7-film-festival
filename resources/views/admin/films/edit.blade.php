<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-admin.header  />
        <x-admin.films.tableau-edit :genres="$genres" :movie="$movie"/>
    </main>
</x-layout>
