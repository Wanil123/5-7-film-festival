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
                                alt="Affiche du film {{ $movie['title'] }}"
                                width="640" height="960"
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

                    @if ($embedUrl)
                        <div class="relative w-full overflow-hidden" style="padding-bottom: 56.25%; height: 0;">
                            <iframe class="absolute top-0 left-0 h-full w-full"
                                src="{{ $embedUrl }}"
                                title="Bande-annonce de {{ $movie['title'] }}"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        </div>
                    @elseif (!empty($movie['trailer_url']))
                        <a href="{{ $movie['trailer_url'] }}" class="underline" rel="noopener">Voir la bande-annonce</a>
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

    @if (count($similarMovies))
        <section class="bg-blanc px-4 py-16">
            <div class="mx-auto w-full max-w-[1300px]">
                <h2 class="text-2xl font-bold mb-6">Dans le même genre</h2>
                <div class="grid grid-cols-2 gap-6 lg:grid-cols-4">
                    @foreach ($similarMovies as $similarMovie)
                        <a href="{{ route('programmation.movies.show', urlencode($similarMovie['title'])) }}" class="group">
                            <img src="{{ asset('images/movies/' . $similarMovie['image']) }}"
                                alt="Affiche du film {{ $similarMovie['title'] }}"
                                width="300" height="450"
                                loading="lazy" decoding="async"
                                class="mb-3 aspect-[2/3] w-full object-cover">
                            <span class="font-semibold group-hover:underline">{{ $similarMovie['title'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="bg-white">
        <x-base.footer />
    </div>

</x-layout>
