@props([
    'genres'
])

<div class="flex flex-col justify-center max-w-[1600px] min-h-screen m-auto px-4 py-28">

    <header class="text-center 2xl:text-end">
        <x-text.h2>
            Les genres présentés
        </x-text.h2>
    </header>

    {{-- LISTE DES GENRES --}}
    <div class="grid my-20 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5 gap-20 2xl:gap-0">

        @foreach ($genres as $genre)
            <article class="group space-y-2 w-fit m-auto bg-white p-5 rounded-sm">

                {{-- DATE --}}
                <div class="flex flex-row items-center justify-start lg:justify-between lg:mb-4">
                    <p class="text-xl mb-5 lg:mb-0">{{ $genre->formatted_date }}</p>

                    <span
                        class="material-symbols-rounded text-3xl rotate-45 lg:rotate-90 group-hover:rotate-45 transition-transform duration-300 hidden lg:block">
                        arrow_downward
                    </span>
                </div>

                {{-- TITRE ET IMAGE --}}
                <a href="{{ route('programmation.genre', $genre->title) }}#horaire">
                    <div class="relative w-[240px] h-[280px] overflow-hidden rounded-sm">
                        <div class="absolute top-0 right-0 z-50 m-4 px-4 rounded-full bg-{{ $genre->color }}">
                            <x-text.h3>
                                {{ $genre->title }}
                            </x-text.h3>
                        </div>

                        <img src="{{ asset('images/genres/' . $genre->image) }}"
                            alt="Image du genre {{ $genre->title }}"
                            loading="lazy" decoding="async"
                            class="absolute right-0 h-full w-full object-cover lg:grayscale lg:group-hover:grayscale-0 scale-110 lg:group-hover:scale-125 transition duration-200 ease-linear">
                    </div>
                </a>

                {{-- LIEN VERS lE GENRE SUR MOBILE --}}
                <a href="{{ route('programmation.genre', $genre->title) }}#horaire" class="flex flex-row space-x-2 justify-end lg:hidden">
                    <span class="text-xl text-noir underline underline-offset-8">
                        Voir plus
                    </span>

                    <span class="material-symbols-rounded text-2xl rotate-90">
                        arrow_downward
                    </span>
                </a>
            </article>
        @endforeach

    </div>

    {{-- CALL TO ACTION --}}
    <div class="flex flex-col items-center 2xl:items-end">
        <x-link.call-to-action route="{{ route('programmation.index') }}">
            Regarde l'horaire complet
        </x-link.call-to-action>
    </div>

</div>
