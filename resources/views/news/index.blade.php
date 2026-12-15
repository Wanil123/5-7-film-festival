<x-layout>

    <x-base.header />

    <main>

        <x-page.header titre="Actualités" soustitre="Tout ce que vous devez savoir concernant le festival" />

        <section class="min-h-screen px-4 py-28 bg-blanc">
            <div class="max-w-[1600px] mx-auto space-y-16">

                {{-- BREADCRUMB --}}
                <nav class="text-xl">
                    <a href="{{ route('index') }}" class="text-gray-400 hover:text-noir transition duration-150">Accueil</a>
                    <span class="mx-1">&gt;</span>
                    <span>Actualités</span>
                </nav>

                {{-- LISTE DES ACTUALITÉS --}}
                <div class="grid gap-12 grid-cols-1 my-20 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($news as $article)

                        <article class="group transition duration-150 bg-white p-8 lg:hover:scale-105">

                            {{-- IMAGE ARTICLE --}}
                            <div class="h-48 rounded-sm overflow-hidden">
                                <a href="{{ route('news.show', $article->id) }}">
                                    @if (\File::exists(public_path("images/news/" . $article->image)))
                                        <img src="{{ asset('images/news/'. $article->image) }}" alt="{{ $article->title }}" loading="lazy" decoding="async" class="object-cover w-full h-full">
                                    @else
                                        <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" loading="lazy" decoding="async" class="object-cover w-full h-full">
                                    @endif
                                </a>
                            </div>

                            {{-- INFO ARTICLE --}}
                            <div class="my-4">
                                <time datetime="2024-02-10" class="opacity-70">
                                    {{ $article->formatted_date }}
                                </time>

                                <a href="{{ route('news.show', $article->id) }}">
                                    <x-text.h3>{{ $article->title }}</x-text.h3>
                                </a>

                                <x-text.paragraphe class="mt-4">
                                    {{ Str::limit($article->text, 150) }}
                                </x-text.paragraphe>
                            </div>

                            {{-- VOIR PLUS --}}
                            <div>
                                <a href="{{ route('news.show', $article->id) }}" class="flex items-center space-x-3 text-xl">
                                    <span class="underline font-medium lg:no-underline lg:group-hover:underline transition duration-300">
                                        Voir plus
                                    </span>
                                    <span class="material-symbols-rounded rotate-90 lg:rotate-180 lg:group-hover:rotate-90 transition-transform duration-150">
                                        arrow_downward
                                    </span>
                                </a>
                            </div>

                        </article>

                    @endforeach
                </div>

                {{-- RETOUR --}}
                <div class="flex justify-center">
                    <x-link.call-to-action route="{{ route('index') }}">
                        Retour à la page d'accueil
                    </x-link.call-to-action>
                </div>

            </div>
        </section>

    </main>

    <x-base.footer />

</x-layout>
