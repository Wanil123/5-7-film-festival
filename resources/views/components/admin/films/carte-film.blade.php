@props(['movie'])

<div class="bg-gris_pale rounded-sm flex flex-row justify-between sm:items-center p-6">

    <div class="flex flex-col sm:flex-row gap-6 sm:gap-0 sm:w-3/4 lg:w-3/5 sm:justify-between">
        <div>
            <p>
                Titre
            </p>
            <p>
                <strong>
                    {{ $movie->title }}
                </strong>
            </p>
        </div>

        <div>
            <p>
                Genre
            </p>

            <p>
                <strong>
                    {{ $movie->genre->title }}
                </strong>
            </p>

        </div>

        <div>
            <p>
                Date
            </p>
            <p>
                <strong>
                    {{ $movie->genre->formatted_date }}
                </strong>
            </p>

        </div>

        <div>
            <p>
                Horaire
            </p>
            <p>
                <strong>
                    {{ $movie->schedule }}
                </strong>
            </p>

        </div>

    </div>

    {{-- BUTTONS --}}
    <div class="flex flex-col sm:flex-row">
        <x-link.edit-show route="movie.edit" :id="$movie->id" />
        <x-form.btn-suppression route="movie.destroy" :id="$movie->id" />
    </div>

</div>
