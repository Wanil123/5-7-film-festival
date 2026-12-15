@props([
    'roles',
    'user'
    ])

<section class="bg-gris_pale flex flex-col items-center pb-24 lg:pb-12 lg:max-h-screen lg:w-full">
    <div
        class="flex flex-col-reverse items-center gap-8 my-12 rounded-sm lg:flex-row lg:w-full lg:p-12 lg:my-0 lg:justify-between ">
        <x-text.h2>
            Administration
        </x-text.h2>

        <x-message.welcome />
    </div>

    <div
        class="bg-white flex flex-col lg:flex-grow items-center gap-12 py-16 lg:py-12 w-11/12 rounded-sm lg:overflow-auto lg:box-border">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:w-full sm:px-9">
            <x-text.h3>
                Modifier un membre
            </x-text.h3>

            <a class="bg-green-600 hover:bg-green-800 text-white font-bold py-2 px-4 rounded" href="{{ route('user.show', ['id' => $user->id]) }}">Réservations du membre</a>
        </div>

        <div class="bg-gris_pale flex justify-center w-11/12 lg:overflow-y-scroll">
            <form class="w-full max-w-screen-sm flex flex-col space-y-4 p-6" action="{{ route('user.update', ['id' => $user->id]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <x-form.input name="id" type="hidden" placeholder="id" value="{{ $user->id }}"/>

                {{-- FIRST NAME --}}
                <div>
                    <x-message.error-input name="firstname" />
                    <x-form.input name="firstname" type="text" placeholder="Prénom" value="{{ old('firstname') ?? $user->firstname }}"/>
                </div>

                {{-- LAST NAME --}}
                <div>
                    <x-message.error-input name="lastname" />
                    <x-form.input name="lastname" type="text" placeholder="Nom" value="{{ old('lastname') ?? $user->lastname }}" />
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

                {{-- ROLE --}}
                <div>
                    <x-message.error-input name="role_id" />
                    <select name="role_id" id="role_id"
                        class="w-full mb-4 p-2 border rounded-md form-select">
                        @forelse ($roles as $role)
                            <option value="{{ $role->id }}"
                                @if (old('role_id') == $role->id) selected @endif>
                                {{ $role->title }}
                            </option>
                        @empty
                            <option disabled>
                                Aucune journée
                            </option>
                        @endforelse
                    </select>
                </div>

                <x-form.submit value="Modifier le membre!" />
            </form>
        </div>
    </div>
</section>
