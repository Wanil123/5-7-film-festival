<div class="flex flex-col items-center min-h-screen py-36 px-4 max-w-[1600px] mx-auto">
    <div class="w-full lg:flex lg:flex-row-reverse lg:justify-between lg:max-w-full max-w-[800px]">

        {{-- COLONNE GAUCHE || FORMULAIRE DE CONTACT --}}
        <div class="lg:w-1/2">
            <header class="mb-10">
                <x-text.h2>
                    Tu as des questions?
                    <span class="block">Écris-nous!</span>
                </x-text.h2>
            </header>

            {{-- FORMULAIRE DE CONTACT --}}
            <form action="{{ route('contact.store') }}#contact" method="POST" class="space-y-4 rounded-sm">
                @csrf
                <div>
                    <x-message.error-input name="fullname" />
                    <x-form.input name="fullname" type="text" placeholder="Nom complet" />
                </div>
                <div>
                    <x-message.error-input name="email" />
                    <x-form.input name="email" type="email" placeholder="Courriel" />
                </div>
                <div>
                    <x-message.error-input name="message" />
                    <textarea name="message" placeholder="Message" aria-label="Message" cols="30" rows="10" class="w-full py-2 px-3 text-noir font-medium border-2 border-gris_pale rounded-sm shadow appearance-none leading-tight focus:outline-none focus:shadow-outline">{{ old('message') }}</textarea>
                </div>
                <div>
                    <x-form.submit value="Envoyez" colorBg="bg-white" colorText="text-noir" />
                </div>
            </form>

            {{-- COORDONNÉES DESKTOP --}}
            <div class="hidden lg:flex lg:flex-row-reverse lg:justify-between mt-14 w-full">
                <div>
                    <x-text.h5>Billeterie sur place</x-text.h5>
                    <p>2800 Ave du Cosmodôme, Laval, QC H7T 2X1</p>
                </div>
                <div>
                    <x-text.h5>Informations générales</x-text.h5>
                    <p>1-855-800-2114</p>
                    <p>infofestival@fdf.ca</p>
                </div>
            </div>
        </div>

        {{-- COLONNE DROITE || GOOGLE MAP --}}
        <div class="lg:w-1/2 mt-10 lg:mt-0 lg:mr-10">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2793.3370150356477!2d-73.74487212372057!3d45.56366097107567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4cc923c5e3589ec1%3A0x8a14f3982c7c6084!2sCin%C3%A9plex%20Laval!5e0!3m2!1sfr!2sca!4v1727965252978!5m2!1sfr!2sca" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-[400px] lg:h-full rounded-sm">
            </iframe>

            {{-- COORDONNÉES MOBILE --}}
            <div class="mt-10 lg:hidden">
                <div>
                    <x-text.h5>Billeterie sur place</x-text.h5>
                    <p>2800 Ave du Cosmodôme, Laval, QC H7T 2X1</p>
                </div>
                <div>
                    <x-text.h5>Informations générales</x-text.h5>
                    <p>1-855-800-2114</p>
                    <p>infofestival@fdf.ca</p>
                </div>
            </div>
        </div>
    </div>
</div>
