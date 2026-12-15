<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-admin.header  />
        <x-admin.tableau :users="$users" />
    </main>
</x-layout>
