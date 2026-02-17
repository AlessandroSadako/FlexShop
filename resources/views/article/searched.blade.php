<x-layout>
    <div class="container-fluid">
        <div class="row py-5 justify-content-center align-items-center text-center">
            <div class="col-12">
                <h1 class="display-1">{{ __('ui.searchResult') }} <span class="fst-italic">{{ $query }}</span></h1>
            </div>
        </div>

        <div class="container">
            <div class="d-flex justify-content-center py-5 my-5 gap-5 flex-wrap">
                @forelse ($articles as $article)
                    <div class="">
                        <x-card :article="$article" />
                    </div>
                @empty
                    <div class="">
                        <h3 class="text-center">{{ __('ui.noArticles') }}</h3>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <div>
                {{ $articles->links() }}
            </div>
        </div>
    </div>
</x-layout>
