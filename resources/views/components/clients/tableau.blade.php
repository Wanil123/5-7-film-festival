@props(['reservations'])

<section class="bg-gris_pale flex flex-col items-center pb-24 lg:pb-12 lg:max-h-screen lg:w-full">
    <div
        class="flex flex-col-reverse items-center gap-8 my-12 rounded-sm lg:flex-row lg:w-full lg:p-12 lg:my-0 lg:justify-between ">
        <x-text.h2>
            Tableau de bord
        </x-text.h2>

        <x-message.welcome />
    </div>

    <div class="bg-white flex flex-col lg:flex-grow items-center gap-12 py-16 lg:py-12 w-11/12 rounded-sm lg:overflow-auto lg:box-border">
        <div class="flex flex-row sm:items-start sm:w-full sm:px-9">
            <x-text.h3>
                Réservations
            </x-text.h3>
        </div>

        <div class="w-11/12 flex flex-col gap-8 lg:overflow-y-scroll">
            @if ($reservations->isEmpty())
                <x-text.h3>
                    Aucun forfait de réservé
                </x-text.h3>

            @else
                @foreach ($reservations as $reservation)
                    <x-clients.carte-reservation :reservation="$reservation" />
                @endforeach

            @endif

        </div>
    </div>
</section>
