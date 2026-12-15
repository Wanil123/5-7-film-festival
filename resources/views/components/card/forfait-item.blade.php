@props([
    'title',
    'price',
])
<article class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200 forfait-card flex flex-col justify-between h-full">
    <div class="bg-black text-white p-6 text-center border-b-4 border-white">
        <h2 class="text-3xl font-bold">{{ $title }}</h2>
        <p class="text-6xl font-extrabold mt-2">{{ $price }}</p>
    </div>
    <div class="p-6 leading-relaxed flex-grow">
        <p class="mb-4">{{ $slot }}</p>
    </div>
    <div class="p-6">
        <select class="w-full mb-4 p-2 border rounded-md form-select">
            <option>Sélectionnez une journée</option>
            <option>16 Mars 2024</option>
            <option>17 Mars 2024</option>
        </select>
        <button class="w-full bg-black text-white py-3 rounded-md hover:bg-gray-800 transition">Réserver</button>
    </div>
</article>
