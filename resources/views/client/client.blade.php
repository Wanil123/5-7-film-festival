<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-clients.header />
        <x-clients.tableau :reservations="$reservations" />
    </main>
</x-layout>
