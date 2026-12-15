<x-layout>
    <main class="lg:flex lg:flex-row">
        <x-admin.header  />
        <x-admin.tableau-edit :user="$user" :roles="$roles" />
    </main>
</x-layout>
