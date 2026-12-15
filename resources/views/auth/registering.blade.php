<x-layout>
    <section class="bg-blanc lg:w-4/5 lg:h-screen">
        <x-base.header />

        <div class="m-auto w-full max-w-xs sm:max-w-sm lg:max-w-md">

            <div class="text-center mt-20">
                <x-text.h2>
                    Inscription
                </x-text.h2>
            </div>

            <form action="{{ route('registering.store') }}" class="pt-10 px-10 pb-28 space-y-4" method="POST">
                @csrf

                {{-- FIRST NAME --}}
                <div>
                    <x-message.error-input name="firstname" />
                    <x-form.input name="firstname" type="text" placeholder="Prénom" />
                </div>

                {{-- LAST NAME --}}
                <div>
                    <x-message.error-input name="lastname" />
                    <x-form.input name="lastname" type="text" placeholder="Nom" />
                </div>

                {{-- EMAIL --}}
                <div>
                    <x-message.error-input name="email" />
                    <x-form.input name="email" type="text" placeholder="Courriel" />
                </div>

                {{-- PASSWORD --}}
                <div>
                    <x-message.error-input name="password" />
                    <x-form.input name="password" type="password" placeholder="Mot de passe" />
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div>
                    <x-message.error-input name="confirm_password" />
                    <x-form.input name="confirm_password" type="password" placeholder="Confirmer mot de passe" />
                </div>

                {{-- SUBMIT --}}
                <div>
                    <x-form.submit value="S'inscrire" />
                </div>

                {{-- RETURN TO CONNEXION --}}
                <div class="flex flex-col items-center text-gris">
                    <p>Vous avez déjà un compte?</p>
                    <a class="text-decoration-line: underline" href="{{ route('connexion') }}">Se connecter</a>
                </div>
            </form>
        </div>
    </section>
</x-layout>
