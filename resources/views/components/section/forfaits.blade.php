@props([
    'packages'
])

<div class="flex flex-col justify-center max-w-[1600px] min-h-screen m-auto px-4 py-28">

    <header class="text-white text-center max-w-[800px] m-auto break-keep">
        <x-text.h2>
            Choisis ton expérience filmique selon nos forfaits
        </x-text.h2>
    </header>

    <div class="w-full grid justify-center gap-12 grid-cols-1 my-20 md:grid-cols-2 lg:grid-cols-3">

        @foreach ($packages as $package)
            <article class="group lg:hover:scale-105 transition-all duration-150 ease-linear bg-blanc p-8">

                {{-- IMAGE --}}
                <div class="h-[200px] rounded-sm overflow-hidden relative">

                    {{-- LIEN --}}
                    <a href="{{ route('packages.index') }}">
                        <img src="{{ asset('images/packages/'. $package->image) }}" alt="" loading="lazy" decoding="async" class="object-cover w-full h-full bg-clip-content">

                        <div class="absolute top-1 w-full h-full p-4 text-white flex flex-col justify-center items-center">
                            <x-text.h3>
                                {{ $package->title }}
                            </x-text.h3>

                            <x-text.h4>
                                {{ $package->price }}
                            </x-text.h4>
                        </div>
                    </a>
                </div>

                {{-- TEXTES --}}
                <div class="my-4">
                    <x-text.paragraphe>
                        {{ $package->description }}
                    </x-text.paragraphe>
                </div>

                {{-- LIEN --}}
                <div>
                    <a href="{{ route('packages.index') }}" class="flex flex-row items-center space-x-3 text-xl">
                        <span
                            class="underline underline-offset-8 font-medium lg:no-underline lg:group-hover:underline transition-all duration-300 ease-linear">
                            En savoir plus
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

</div>
