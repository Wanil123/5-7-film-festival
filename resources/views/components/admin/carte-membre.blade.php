@props(['user'])

<div class="bg-gris_pale rounded-sm flex flex-row justify-between sm:items-center p-6">

    <div class="flex flex-col sm:flex-row gap-6 sm:gap-0 sm:w-3/4 lg:w-3/5 sm:justify-between">
        <div>
            <p>
                Nom
            </p>
            <p>
                <strong>
                    {{ $user->firstname }} {{ $user->lastname }}
                </strong>
            </p>
        </div>

        <div>
            <p>
                Rôle
            </p>
            <p>
                <strong>
                    {{ $user->role->title }}
                </strong>
            </p>

        </div>

        <div>
            <p>
                Inscription
            </p>

            <p>
                <strong>
                    {{ $user->created_at->format('d/m/Y') }}
                </strong>
            </p>

        </div>
    </div>

    {{-- BUTTONS --}}
    <div class="flex flex-col md:flex-row">
        <x-link.edit-show route="user.edit" :id="$user->id" />
        <x-form.btn-suppression route="user.destroy" :id="$user->id" />
    </div>

</div>
