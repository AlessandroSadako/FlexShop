<div class="card mx-auto shadow text-center mb-5 cardCustom p-0">
    <img src="{{ $article->images->isNotEmpty() ? $article->images->first()->getUrl(500, 500) : asset('images/notAvailable.png') }}"
        class="card-img-top" alt="Immagine dell'articolo {{ $article->title }}">
    <div class="card-body">
        <h4 class="card-title text-truncate">{{ $article->title }}</h4>
        <a href="#" class="btn btn-success mb-3">{{ $article->price }}€
            <i class="fa-solid fa-cart-shopping"></i>
        </a>
        <div class="d-flex flex-column justify-content-evenly align-items-center">
            {{-- <p class=" text-muted py-3">{{ $article->desc }}</p> --}}
            <div class=" d-flex align-items-center gap-2">
                {{-- <a href="{{ route('article.byCategory', ['category' => $article->category]) }}"
                    class="btn btn-outline-success">{{ __('ui.' . $article->category->name) }}</a> --}}
                <a href="{{ route('article.show', compact('article')) }}" class="">
                    <i class="fa-solid fa-circle-info fs-2 text-success"></i>
                </a>
            </div>
        </div>
        <h6 class="card-subtitle mt-2 text-body-secondary">
            {{ $article->created_at->diffForHumans() }}
        </h6>
    </div>
</div>
