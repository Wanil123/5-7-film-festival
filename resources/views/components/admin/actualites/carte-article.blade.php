@props(['article'])

<div class="bg-gris_pale rounded-sm flex flex-row justify-between sm:items-center p-6">

    <div class="flex flex-col sm:flex-row gap-6 sm:gap-0 sm:w-3/4 lg:w-3/5 sm:justify-between">
        <div>
            <p>
                Titre
            </p>
            <p>
                <strong>
                    {{ $article->title }}
                </strong>
            </p>
        </div>

        <div>
            <p>
                Date
            </p>
            <p>
                <strong>
                    {{ $article->date }}
                </strong>
            </p>
        </div>

    </div>

    {{-- BUTTONS --}}
    <div class="flex flex-col sm:flex-row">
        <x-link.edit-show route="article.edit" :id="$article->id" />
        <x-form.btn-suppression route="article.destroy" :id="$article->id" />
    </div>

</div>
