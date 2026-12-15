<x-layout>
    <section class="bg-blanc lg:w-4/5 lg:h-screen">

        <x-base.header />

        <div class="m-auto w-full max-w-xs sm:max-w-sm lg:max-w-md">

            <div class="text-center mt-20">
                <x-text.h2>
                    Connexion
                </x-text.h2>
            </div>

            <form action="{{ route('connexion.authenticate') }}" class="pt-10 px-10 pb-28 space-y-4" method="POST">
                @csrf

                <div>
                    <x-message.error-input name="email" />
                    <x-form.input name="email" type="text" placeholder="Courriel" />
                </div>

                <div>
                    <x-message.error-input name="password" />
                    <x-form.input name="password" type="password" placeholder="Mot de passe" />
                </div>

                <div>
                    <x-form.submit value="Se connecter" />
                </div>

                <div class="flex flex-col items-center text-gris">
                    <p>Vous n'avez pas de compte?</p>
                    <a class="text-decoration-line: underline" href="{{ route('registering') }}">S'inscrire</a>
                </div>
            </form>
        </div>

    </section>
</x-layout>
