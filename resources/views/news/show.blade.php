<x-layout>

    <x-base.header />

    <main>

        <section class="min-h-screen px-4 py-28 bg-blanc">
            <div class="max-w-[1600px] mx-auto space-y-16">

                {{-- BREADCRUMB --}}
                <nav class="text-xl">
                    <a href="{{ route('index') }}" class="text-gray-400 hover:text-noir transition duration-150">Accueil</a>
                    <span class="mx-1">&gt;</span>
                    <a href="{{ route('news.index') }}" class="text-gray-400 hover:text-noir transition duration-150">Actualités</a>
                    <span class="mx-1">&gt;</span>
                    <span>{{ $newsItem->title }}</span>
                </nav>

                {{-- L'ACTUALITÉ --}}
                <div class="space-y-10">
                    <x-page.h1-article>
                        {{ $newsItem->title }}
                    </x-page.h1-article>

                    <p class="text-noir text-md mb-4">
                        {{ $newsItem->created_at->format('d M Y') }}
                    </p>

                    <div class="max-h-[500px] rounded-sm overflow-hidden">
                        <a href="{{ route('news.show', $newsItem->id) }}">
                            @if (\File::exists(public_path("images/news/" . $newsItem->image)))
                                <img src="{{ asset('images/news/'. $newsItem->image) }}" alt="{{ $newsItem->title }}" class="object-cover w-full h-full">
                            @else
                                <img src="{{ asset($newsItem->image) }}" alt="{{ $newsItem->title }}" class="object-cover w-full h-full">
                            @endif
                        </a>
                    </div>

                    <div class="bg-white p-8">
                        <x-text.paragraphe>
                            {{ $newsItem->text }}
                        </x-text.paragraphe>
                    </div>
                </div>

                {{-- CALL TO ACTION --}}
                <div class="flex justify-center lg:justify-end">
                    <x-link.call-to-action route="{{ route('news.index') }}">
                        Retour aux actualités
                    </x-link.call-to-action>
                </div>

            </div>
        </section>

    </main>

    <div class="bg-white">
        <x-base.footer />
    </div>

</x-layout>
