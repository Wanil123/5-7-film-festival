<x-layout>
    <x-base.header />

    <section class="bg-blanc min-h-[calc(100vh-5rem)] lg:grid lg:grid-cols-2">
        <div class="m-auto w-full max-w-xs sm:max-w-sm lg:max-w-md">
            <div class="text-center mt-20">
                <x-text.h2>
                    Connexion
                </x-text.h2>
            </div>

            <form action="{{ route('connexion.authenticate') }}" class="pt-10 px-10 pb-28 space-y-4" method="POST">
                @csrf

                @if (session('erreur'))
                    <p class="text-rouge" role="alert">{{ session('erreur') }}</p>
                @endif

                <div>
                    <x-message.error-input name="email" />
                    <x-form.input name="email" type="email" placeholder="Courriel" autocomplete="email" />
                </div>

                <div>
                    <x-message.error-input name="password" />
                    <x-form.input name="password" type="password" placeholder="Mot de passe" autocomplete="current-password" />
                </div>

                <div>
                    <x-form.submit value="Se connecter" />
                </div>

                <div class="flex flex-col items-center text-gris">
                    <p>Vous n'avez pas de compte?</p>
                    <a class="underline" href="{{ route('registering') }}">S'inscrire</a>
                </div>
            </form>
        </div>

        <div class="relative hidden min-h-[320px] lg:block">
            <img src="{{ asset('images/background/bg-desktop.webp') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        </div>
    </section>
</x-layout>
