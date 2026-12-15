@props([
    'genres'
    ])

<section class="bg-gris_pale flex flex-col items-center pb-24 lg:pb-12 lg:max-h-screen lg:w-full">
    <div
        class="flex flex-col-reverse items-center gap-8 my-12 rounded-sm lg:flex-row lg:w-full lg:p-12 lg:my-0 lg:justify-between ">
        <x-text.h2>
            Administration
        </x-text.h2>

        <x-message.welcome />
    </div>

    <div
        class="bg-white flex flex-col lg:flex-grow items-center gap-12 py-16 lg:py-12 w-11/12 rounded-sm lg:overflow-auto lg:box-border">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:w-full sm:px-9">
            <x-text.h3>
                Ajouter un film
            </x-text.h3>
        </div>

        <div class="bg-gris_pale flex justify-center w-11/12 lg:overflow-y-scroll">
            <form class="w-full max-w-screen-sm flex flex-col space-y-4 p-6" action="{{ route('movie.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div>
                    <x-message.error-input name="title" />
                    <x-form.input name="title" type="text" placeholder="Nom complet" />
                </div>

                <div>
                    <x-message.error-input name="schedule" />
                    <x-form.input name="schedule" type="time" placeholder="Horaire" />
                </div>

                <div>
                    <x-message.error-input name="release" />
                    <x-form.input name="release" type="date" placeholder="Sortie" />
                </div>

                <div>
                    <x-message.error-input name="description" />
                    <textarea name="description" placeholder="Description" cols="30" rows="5"
                        class="w-full py-2 px-3 text-noir font-medium border-2 border-gris_pale rounded-sm shadow appearance-none leading-tight focus:outline-none focus:shadow-outline">{{ old('description') }}</textarea>
                </div>

                <div class="bg-white">
                    <x-message.error-input name="image" />
                    <x-form.input name="image" type="file" placeholder="Image" />
                </div>

                <div>
                    <x-message.error-input name="director" />
                    <x-form.input name="director" type="text" placeholder="Réalisateur" />
                </div>

                <div>
                    <x-message.error-input name="trailer_url" />
                    <x-form.input name="trailer_url" type="text" placeholder="URL bande-annonce" />
                </div>

                <div>
                    <x-message.error-input name="length" />
                    <x-form.input name="length" type="number" placeholder="Durée en minute" />
                </div>

                <div>
                    <x-message.error-input name="country" />
                    <x-form.input name="country" type="text" placeholder="Pays" />
                </div>

                <div>
                    <x-message.error-input name="language" />
                    <x-form.input name="language" type="text" placeholder="Langue" />
                </div>

                <div>
                    <x-message.error-input name="subtitle" />
                    <x-form.input name="subtitle" type="text" placeholder="Langue sous-titrage" />
                </div>

                <div>
                    <x-message.error-input name="genre_id" />
                    <select name="genre_id" id="genre_id" class="bg-white font-medium shadow border-2 border-gris_pale rounded-sm w-full py-2 px-3 text-noir leading-tight focus:outline-none focus:shadow-outline">
                        @forelse ($genres as $genre)
                            <option value="{{ $genre->id }}" @if (old('genre_id') == $genre->id) selected @endif>
                                {{ $genre->title }}
                            </option>
                        @empty
                            <option disabled>
                                Aucune journée
                            </option>
                        @endforelse
                    </select>
                </div>

                <x-form.submit value="Créer!" />
            </form>
        </div>
    </div>
</section>
