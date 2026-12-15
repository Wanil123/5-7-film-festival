<x-layout>

    <x-base.header />

    <main>

        <x-page.header titre="Forfaits" soustitre="Nos offres pour une expérience immersive unique" />

        <section class="flex flex-col min-h-screen m-auto px-4 py-28 bg-blanc">
            <div class="max-w-[1600px] m-auto space-y-16">

                {{-- BREADCRUMB --}}
                <nav class="text-xl">
                    <a href="{{ route('index') }}" class="text-gray-400 hover:text-noir transition-all duration-150 ease-linear ">Accueil</a>
                    <span class="mx-1">&gt;</span>
                    <span>Forfaits</span>
                </nav>

                {{-- LISTE DES FORFAITS --}}
                <div class="w-full grid justify-center gap-12 grid-cols-1 my-20 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($packages as $package)
                    <article
                        class="bg-white shadow-lg rounded-sm overflow-hidden border border-gray-200 forfait-card flex flex-col justify-between h-full">
                        <div class="h-[200px] rounded-sm overflow-hidden relative">
                            <div>
                                <div class="absolute z-10 top-1 w-full h-full p-4 text-white flex flex-col justify-center items-center">
                                    <x-text.h3>
                                        {{ $package->title }}
                                    </x-text.h3>
                                    <x-text.h4>
                                        {{ $package->price }}
                                    </x-text.h4>
                                </div>
                                <img src="{{ asset('images/packages/' . $package->image) }}" alt="" loading="lazy" decoding="async" class="h-[300px] w-full object-cover">
                            </div>
                        </div>

                        <div class="p-6 flex flex-col leading-relaxed flex-grow gap-4">
                            <p>
                                {{ $package->description }}
                            </p>
                            <div>
                                <p>
                                    <strong>{{ $package->opening }}h - Ouverture des portes</strong>
                                </p>
                                <p>
                                    <strong>{{ $package->ending }}h - Fin des représentations</strong>
                                </p>
                            </div>
                            <p>
                                {{ $package->note }}
                            </p>
                            <p>
                                <strong>AVERTISSEMENT : 18 ans et +</strong>
                            </p>
                        </div>
                        {{-- Formulaire Genre / Journée --}}
                        <form class="p-6" action="{{ route('reservation.reserve') }}" method="POST">
                            @csrf

                            <input type="hidden" name="package_id" value="{{ $package->id }}">

                            @if ($package->id == 1)
                                <x-message.error-input name="genre_id" />

                                <select name="genre_id" id="genre_id"
                                    class="w-full mb-4 p-2 border rounded-md form-select">
                                    @forelse ($genres as $genre)
                                        <option value="{{ $genre->id }}"
                                            @if (old('genre_id') == $genre->id) selected @endif>
                                            {{ $genre->title }} - {{ $genre->formatted_date }}
                                        </option>
                                    @empty
                                        <option disabled>
                                            Aucune journée
                                        </option>
                                    @endforelse
                                </select>
                            @elseif ($package->id == 2)
                                <x-message.error-input name="first_genre_id" />
                                <x-message.error-input name="second_genre_id" />

                                <select name="first_genre_id" id="first_genre_id"
                                    class="w-full mb-4 p-2 border rounded-md form-select">
                                    @forelse ($genres as $genre)
                                        <option value="{{ $genre->id }}"
                                            @if (old('first_genre_id') == $genre->id) selected @endif>
                                            {{ $genre->title }} - {{ $genre->formatted_date }}
                                        </option>
                                    @empty
                                        <option disabled>
                                            Aucune journée
                                        </option>
                                    @endforelse
                                </select>
                                <select name="second_genre_id" id="second_genre_id"
                                    class="w-full mb-4 p-2 border rounded-md form-select">
                                    @forelse ($genres as $genre)
                                        <option value="{{ $genre->id }}"
                                            @if (old('second_genre_id') == $genre->id) selected @endif>
                                            {{ $genre->title }} - {{ $genre->formatted_date }}
                                        </option>
                                    @empty
                                        <option disabled>
                                            Aucune journée
                                        </option>
                                    @endforelse
                                </select>
                            @endif

                            <x-form.submit value="Réserver!" />
                        </form>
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
