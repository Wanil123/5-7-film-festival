@props(['article'])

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
                Modifier un article
            </x-text.h3>
        </div>

        <div class="bg-gris_pale flex justify-center w-11/12 lg:overflow-y-scroll">
            <form class="w-full max-w-screen-sm flex flex-col space-y-4 p-6" action="{{ route('article.update', ['id' => $article->id]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <x-form.input name="id" type="hidden" placeholder="id" value="{{ $article->id }}"/>

                <div>
                    <x-message.error-input name="title" />
                    <x-form.input name="title" type="text" placeholder="Titre" value="{{ old('title') ?? $article->title }}" />
                </div>

                <div>
                    <x-message.error-input name="text" />
                    <textarea name="text" placeholder="Texte" cols="30" rows="5"
                    class="w-full py-2 px-3 text-noir font-medium border-2 border-gris_pale rounded-sm shadow appearance-none leading-tight focus:outline-none focus:shadow-outline">{{ old('text') ?? $article->text }}</textarea>
                </div>

                <div>
                    <x-message.error-input name="date" />
                    <x-form.input name="date" type="date" placeholder="Date" value="{{ old('date') ?? $article->date }}" />
                </div>

                <div class="bg-white">
                    <x-message.error-input name="image" />
                    <x-form.input name="image" type="file" placeholder="Image" />
                </div>

                <x-form.submit value="Modifier l'article!" />
            </form>
        </div>
    </div>
</section>
