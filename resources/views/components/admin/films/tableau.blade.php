@props(['movies'])

<section class="bg-gris_pale flex flex-col items-center pb-24 lg:pb-12 lg:max-h-screen lg:w-full">
    <div
        class="flex flex-col-reverse items-center gap-8 my-12 rounded-sm lg:flex-row lg:w-full lg:p-12 lg:my-0 lg:justify-between ">
        <x-text.h2>
            Administration
        </x-text.h2>

        <x-message.welcome />
    </div>

    <div class="bg-white flex flex-col lg:flex-grow items-center gap-12 py-16 lg:py-12 w-11/12 rounded-sm lg:overflow-auto lg:box-border">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:w-full sm:px-9">
            <x-text.h3>
                Films
            </x-text.h3>

            <a class="bg-green-600 hover:bg-green-800 text-white font-bold py-2 px-4 rounded" href="{{ route('movie.create') }}">Ajouter un film</a>
        </div>

        <div class="w-11/12 flex flex-col gap-8 lg:overflow-y-scroll">
            @if ($movies->isEmpty())
                <x-text.h3>
                    Il n'y a rien à afficher!
                </x-text.h3>

            @else
                @foreach ($movies as $movie)
                    <x-admin.films.carte-film :movie="$movie" />
                @endforeach

            @endif

        </div>
    </div>
</section>
