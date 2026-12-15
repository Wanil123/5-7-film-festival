<div id="alert-1" class="fixed z-50 bottom-0 right-0 m-4 flex items-center p-4 text-white rounded-lg bg-noir space-x-3" role="alert">
    {{-- Texte --}}
    <div class="text-sm font-medium sm:text-lg">
        <span class="font-black">Oupsi ! </span>
        {{ session('erreur') }}
    </div>

    {{-- BUTTON --}}
    <button type="button"
        class="mx-1.5 -my-1.5 bg-rouge text-noir rounded-lg p-1.5 hover:bg-blanc inline-flex items-center justify-center h-8 w-8"
        data-dismiss-target="#alert-1" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
    </button>
</div>
