<section class="relative isolate flex min-h-[calc(100vh-5rem)] items-center justify-center overflow-hidden px-4 py-24">
    <picture>
        <source media="(max-width: 768px)" srcset="{{ asset('images/background/bg-mobile.webp') }}">
        <img src="{{ asset('images/background/bg-desktop.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    </picture>

    <video class="bg-video absolute inset-0 -z-10 h-full w-full object-cover"
        poster="{{ asset('images/background/bg-desktop.webp') }}"
        muted loop playsinline preload="none"
        data-src="{{ asset('video/background_video.mp4') }}"></video>

    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-blanc/30 via-blanc/55 to-blanc"></div>

    <div class="relative flex flex-col items-center text-center">
        <x-text.h1>
            Les 5 genres du 7e art
        </x-text.h1>

        <x-text.slogan>
            Le cinéma sous toutes ses formes, du 17 au 21 novembre 2027
        </x-text.slogan>

        <div class="mt-10">
            <x-link.call-to-action route="#programmation">
                Découvre l'horaire du festival
            </x-link.call-to-action>
        </div>
    </div>
</section>

<script>
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('video[data-src]').forEach((video) => {
            video.src = video.dataset.src;
            video.play().catch(() => {});
        });
    }
</script>
