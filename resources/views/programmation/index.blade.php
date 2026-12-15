<x-layout>

    <x-base.header />

    <main>

        <x-page.header titre="Horaire" soustitre="Découvrez les films associés à nos 5 genres présentés" />

        <section class="flex flex-col min-h-screen m-auto px-4 py-28 bg-blanc scroll-m-11" id="horaire">
            <div class="max-w-[1600px] m-auto space-y-16">

                {{-- BREADCRUMB --}}
                <nav class="text-xl">
                    <a href="{{ route('index') }}"
                        class="text-gray-400 hover:text-noir transition-all duration-150 ease-linear ">Accueil</a>
                    <span class="mx-1">&gt;</span>
                    <span>Horaire</span>
                </nav>

                {{-- FILTRE --}}
                <div id="filtre-horaire"
                    data-complet="{{ $filteredGenre ? '0' : '1' }}"
                    data-actif="{{ is_string($filteredGenre) ? $filteredGenre : '' }}"
                    data-tous="{{ route('programmation.index') }}#horaire"
                    data-genres='@json($genres->map(fn ($genre) => ["title" => $genre->title, "href" => route("programmation.genre", $genre->title)."#horaire"])->values())'>
                    <div class="flex justify-center flex-wrap gap-4 py-6">
                        @foreach ($genres as $genre)
                            <x-programmation.filtre-link route="{{ route('programmation.genre', $genre->title) }}#horaire"
                                :actif="(is_array($filteredGenre) && $filteredGenre['genre'] === $genre->title) ||
                                    (is_string($filteredGenre) && $filteredGenre === $genre->title)" color="{{ $genre->color }}">
                                {{ $genre->title }}
                            </x-programmation.filtre-link>
                        @endforeach

                        <x-programmation.filtre-link route="{{ route('programmation.index') }}#horaire" :actif="!isset($filteredGenre)">
                            Tous
                        </x-programmation.filtre-link>
                    </div>
                </div>

                {{-- TITRE --}}
                <div class="flex flex-col items-center justify-center lg:flex-row lg:justify-between">
                    @if (isset($filteredGenre))
                        <x-text.h2>
                            {{ is_array($filteredGenre) ? $filteredGenre['genre'] : $filteredGenre }}
                        </x-text.h2>

                        <div class="opacity-30">
                            <x-text.h3>
                                {{-- Si le nom du filteredGenre est == au titre genre --}}
                                @foreach ($genres as $genre)
                                    @if ($filteredGenre == $genre->title)
                                        {{ $genre->formatted_date }}
                                    @endif
                                @endforeach
                            </x-text.h3>
                        </div>
                    @else
                        <x-text.h2>
                            Horaire de la semaine
                        </x-text.h2>

                        <div class="opacity-30">
                            <x-text.h3>
                                17 au 21 novembre 2027
                            </x-text.h3>
                        </div>
                    @endif
                </div>

                {{-- LISTE DES ACTIVITÉS --}}
                <div class="w-full grid justify-center gap-12 grid-cols-1 my-20 md:grid-cols-2 lg:grid-cols-3">

                    @foreach ($movies as $movie)
                        <article data-film data-genre="{{ $movie['genre'] ?? '' }}" class="group lg:hover:scale-105 transition-all duration-150 ease-linear bg-white p-8">
                            {{-- IMAGE --}}
                            <div class="aspect-[2/3] rounded-sm overflow-hidden bg-noir">
                                <a href="{{ route('programmation.movies.show', urlencode($movie['title'])) }}">
                                    <img src="{{ asset('images/movies/' . $movie['image']) }}"
                                        alt="Affiche du film {{ $movie['title'] }}"
                                        width="400" height="600"
                                        loading="lazy" decoding="async"
                                        class="object-cover w-full h-full">
                                </a>
                            </div>

                            {{-- TEXTES --}}
                            <div class="my-4">
                                <a href="{{ route('programmation.movies.show', urlencode($movie['title'])) }}">
                                    <x-text.h3>
                                        {{ $movie['title'] }}
                                    </x-text.h3>
                                </a>

                                <div class="mt-4">
                                    <x-text.paragraphe>
                                        {{ Str::limit($movie['description'], 150) }}
                                    </x-text.paragraphe>
                                </div>
                            </div>

                            {{-- LIEN --}}
                            <div>
                                <a href="{{ route('programmation.movies.show', urlencode($movie['title'])) }}"
                                    class="flex flex-row items-center space-x-3 text-xl">
                                    <span
                                        class="underline underline-offset-8 font-medium lg:no-underline lg:group-hover:underline transition-all duration-300 ease-linear">
                                        Voir plus
                                    </span>

                                    <span
                                        class="material-symbols-rounded rotate-90 lg:rotate-180 lg:group-hover:rotate-90 transition-transform duration-150 ease-linear">
                                        arrow_downward
                                    </span>
                                </a>
                            </div>
                        </article>
                    @endforeach

                </div>

                {{-- CALL TO ACTION --}}
                <div class="flex flex-col items-center">
                    <x-link.call-to-action route="{{ route('index') }}">
                        Retour à la page d'accueil
                    </x-link.call-to-action>
                </div>

            </div>
        </section>

    </main>

    <x-base.footer />

</x-layout>
