<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-admin.header  />
        <x-admin.actualites.tableau :news="$news" />
    </main>
</x-layout>
