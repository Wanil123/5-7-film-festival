@props(['reservation'])

<div class="bg-gris_pale rounded-sm flex flex-row justify-between sm:items-center p-6">

    <div class="flex flex-col sm:flex-row gap-6 sm:gap-0 sm:w-3/4 lg:w-3/5 sm:justify-between">
        <div>
            <p>
                Nom du forfait
            </p>
            <p>
                <strong>
                    {{ $reservation->package->title }}
                </strong>
            </p>
        </div>

        <div>
            <p>
                Date
            </p>
            @if ($reservation->genres->isEmpty())
                <p>
                    <strong>
                        Tous
                    </strong>
                </p>
            @else
                @foreach ($reservation->genres as $genre)
                    <p>
                        <strong>
                            {{ $genre->formatted_date }}
                        </strong>
                    </p>
                @endforeach

            @endif
        </div>

        <div>
            <p>
                Genre
            </p>
            @if ($reservation->genres->isEmpty())
                <p>
                    <strong>
                        Tous
                    </strong>
                </p>
            @else
                @foreach ($reservation->genres as $genre)
                    <p>
                        <strong>
                            {{ $genre->title }}
                        </strong>
                    </p>
                @endforeach
            @endif
        </div>

        <div>
            <p>
                Prix
            </p>
            <p>
                <strong>
                    {{ $reservation->package->price }}$
                </strong>
            </p>
        </div>
    </div>

    <x-form.btn-suppression route="reservation.destroy" :id="$reservation->id" />

</div>
