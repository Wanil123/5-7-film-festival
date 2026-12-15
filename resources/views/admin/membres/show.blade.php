<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-admin.header  />
        <x-clients.tableau :reservations="$reservations" />
    </main>
</x-layout>
