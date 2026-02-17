<x-layout>
    <h1 class="display-1 text-center my-5 title">{{ __('ui.' . $category->name) }}</h1>

    <div class="container">
        <div class="d-flex justify-content-center py-5 my-5 gap-5 flex-wrap">
            @forelse ($articles as $article)
                <div class="">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="">
                    <h2 class="text-center">{{ __('ui.noArticlesCreated') }}</h2>
                </div>
            @endforelse
        </div>
    </div>
    </div>
    </div>
    <div class="d-flex justify-content-center">
        <div>
            {{ $articles->links() }}
        </div>
    </div>
</x-layout>
