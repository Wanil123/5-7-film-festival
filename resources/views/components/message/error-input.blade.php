@props(['name'])

@error($name)
  <div id="alert-1" class="mb-4 flex items-center p-2 text-noir rounded-sm bg-white border-t-4 border-rouge" role="alert">

    {{-- Texte --}}
    <div class="text-md">
        <span class="font-black">Oh oh ! </span>
        {{ $message }}
    </div>

</div>

@enderror
