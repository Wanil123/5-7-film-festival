<x-layout>
    <x-base.header />

    <section class="bg-blanc min-h-[calc(100vh-5rem)] lg:grid lg:grid-cols-2">
        <div class="m-auto w-full max-w-xs sm:max-w-sm lg:max-w-md">
            <div class="text-center mt-20">
                <x-text.h2>
                    Inscription
                </x-text.h2>
            </div>

            <form action="{{ route('registering.store') }}" class="pt-10 px-10 pb-28 space-y-4" method="POST">
                @csrf

                <div>
                    <x-message.error-input name="firstname" />
                    <x-form.input name="firstname" type="text" placeholder="Prénom" autocomplete="given-name" />
                </div>

                <div>
                    <x-message.error-input name="lastname" />
                    <x-form.input name="lastname" type="text" placeholder="Nom" autocomplete="family-name" />
                </div>

                <div>
                    <x-message.error-input name="email" />
                    <x-form.input name="email" type="email" placeholder="Courriel" autocomplete="email" />
                </div>

                <div>
                    <x-message.error-input name="password" />
                    <x-form.input name="password" type="password" placeholder="Mot de passe" autocomplete="new-password" />
                </div>

                <div>
                    <x-message.error-input name="confirm_password" />
                    <x-form.input name="confirm_password" type="password" placeholder="Confirmer mot de passe" autocomplete="new-password" />
                </div>

                <div>
                    <x-form.submit value="S'inscrire" />
                </div>

                <div class="flex flex-col items-center text-gris">
                    <p>Vous avez déjà un compte?</p>
                    <a class="underline" href="{{ route('connexion') }}">Se connecter</a>
                </div>
            </form>
        </div>

        <div class="relative hidden min-h-[320px] lg:block">
            <img src="{{ asset('images/background/bg-desktop.webp') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        </div>
    </section>
</x-layout>
