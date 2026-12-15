<x-layout>

    <x-base.header />

    <main>

        <section class="flex flex-col min-h-screen px-4 py-28 bg-blanc">
            <div class="max-w-[1600px] mx-auto w-full space-y-16">

                {{-- BREADCRUMB --}}
                <nav class="text-xl">
                    <a href="{{ route('index') }}"
                        class="text-gray-400 hover:text-noir transition-all duration-150 ease-linear">Accueil</a>
                    <span class="mx-1">&gt;</span>
                    <a href="{{ route('programmation.index') }}"
                        class="text-gray-400 hover:text-noir transition-all duration-150 ease-linear ">Horaire</a>
                    <span class="mx-1">&gt;</span>
                    <span>{{ $movie['title'] }}</span>
                </nav>

                <div class="w-full mx-auto">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6">

                        {{-- Récupération de la couleur du genre en fonction du $currentGenre --}}
                        @foreach ($genres as $genre)
                            @if ($currentGenre == $genre->title)
                                <a href="{{ route('programmation.genre', $genre->title) }}"
                                    class="px-6 py-3 rounded-full text-xl transition delay-50 ease-linear bg-{{ $genre->color }} hover:text-blanc">
                                    {{ $currentGenre }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Informations sur le film --}}
                        <div class="text-center mt-4 sm:mt-0 sm:text-right">

                            @foreach ($genres as $genre)
                                @if ($currentGenre == $genre->title)
                                    <p class="text-sm sm:text-lg text-gray-800"><strong>Date :</strong>
                                        {{ $genre->formatted_date }}</p>
                                @endif
                            @endforeach

                            <p class="text-sm sm:text-lg text-gray-800"><strong>Heure :</strong>
                                {{ $movie['schedule'] }}</p>
                        </div>
                    </div>

                    {{-- Image du film --}}
                    <div class="flex justify-center mb-8">
                        <div class="w-full max-w-[320px] sm:max-w-xs md:max-w-md lg:max-w-xl">
                            <img src="{{ asset('images/movies/' . $movie['image']) }}"
                                alt="Image du film {{ $movie['title'] }}"
                                class="w-full h-auto object-cover rounded-sm">
                        </div>
                    </div>
                </div>

                {{-- Description du film --}}
                <div class="mx-auto w-full bg-white p-6 space-y-2">
                    <x-text.h2>
                        Description
                    </x-text.h2>

                    <x-text.paragraphe>
                        {{ $movie['description'] }}
                    </x-text.paragraphe>
                </div>

                {{-- Trailer --}}
                <div class="mx-auto w-full bg-white p-6 space-y-2">
                    <x-text.h2>
                        Bande annonce
                    </x-text.h2>

                    @if ($movie['trailer_url'])
                        @php

                            if (strpos($movie['trailer_url'], 'watch?v=') !== false) {
                                $embedUrl = str_replace('watch?v=', 'embed/', $movie['trailer_url']);
                            } else {
                                $embedUrl = $movie['trailer_url'];
                            }

                        @endphp

                        <div class="w-full"
                            style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden;">
                            <iframe class="absolute top-0 left-0 w-full h-full" src="{{ $embedUrl }}"
                                frameborder="0" allowfullscreen></iframe>
                        </div>
                    @endif
                </div>

                <div class="mx-auto w-full bg-noir text-blanc p-6 space-y-4">
                    <x-text.h2>
                        Fiche technique
                    </x-text.h2>

                    <div class="space-y-1 sm:flex sm:flex-row sm:space-y-0 sm:justify-between">
                        <p><strong class="sm:block">Réalisateur:</strong> {{ $movie['director'] }}</p>
                        <p><strong class="sm:block">Durée:</strong> {{ $movie['length'] }} minutes</p>
                        <p><strong class="sm:block">Représentation:</strong> {{ $movie['schedule'] }}</p>
                        <p><strong class="sm:block">Pays:</strong> {{ $movie['country'] }}</p>
                    </div>
                </div>

                {{-- CALL TO ACTION --}}
                <div class="flex flex-col items-center">
                    <x-link.call-to-action route="{{ route('programmation.index') }}">
                        Retour à l'horaire complet
                    </x-link.call-to-action>
                </div>

            </div>

        </section>

    </main>

    <!-- Dans le meme genre -->
    {{-- <section class="bg-gray-100 py-8 sm:py-10">
        <div class="container mx-auto w-full max-w-[1300px]">
            <h3 class="text-xl sm:text-2xl font-bold mb-2">Dans le même genre</h3>
            <span class="px-3 py-1 bg-yellow-400 text-black rounded-md text-sm mb-4 inline-block">{{ $currentGenre }}</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($similarMovies as $similarMovie)
                    <div>
                        <img src="{{ asset('images/movies/' . $similarMovie['image']) }}" alt="{{ $similarMovie['title'] }}"
                             class="w-full h-auto object-cover rounded-lg shadow-lg mb-4">
                        <h4 class="text-base sm:text-lg font-semibold">{{ $similarMovie['title'] }}</h4>
                        <a href="{{ route('programmation.movies.show', $similarMovie->id) }}" class="text-blue-500 hover:underline">Voir le film &rarr;</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section> --}}

    <div class="bg-white">
        <x-base.footer />
    </div>

</x-layout>
