<x-layout>
    <h1 class="display-1 text-center my-5 title">{{ __('ui.Details') }}</h1>
    <div class="container">
        <div class="row hCustom justify-content-center py-5">
            <div class="col-12 col-md-6 mb-3">

                <div id="carouselExample" class="carousel slide">
                    <div class="carousel-inner rounded">
                        @if ($article->images->count() > 0)
                            <div class="carousel-item active carousel-img">
                                <img src="{{ $article->images[0]->getUrl(500, 500) }}"
                                    alt="Immagine 1 di {{ $article->title }}"
                                    class="carousel-img-inner d-block w-100 rounded shadow">
                            </div>
                            @for ($i = 1; $i < count($article->images); $i++)
                                <div class="carousel-item carousel-img">
                                    <img src="{{ $article->images[$i]->getUrl(500, 500) }}"
                                        alt="Immagine {{ $i + 1 }} di {{ $article->title }}"
                                        class="carousel-img-inner d-block w-100 rounded shadow">
                                </div>
                            @endfor
                        @else
                            <div class="carousel-item active carousel-img">
                                <img src="{{ asset('images/notAvailable.png') }}" alt="Not Available"
                                    class="carousel-img-inner d-block w-100 rounded shadow">
                            </div>
                        @endif
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"><i
                                class="bi bi-chevron-left"></i></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"><i
                                class="bi bi-chevron-right"></i></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

            </div>
            <div class="col-12 col-md-6 mb-3 hCustom text-center">
                <h3 class=" fs-4 text-muted">{{ __('ui.' . $article->category->name) }}</h3>
                <h2 class="display-5 fw-bold">{{ $article->title }}</h2>
                <div class="d-flex flex-column justify-content-center h-75">
                    <h4 class="fw-bold">{{ __('ui.Price') }}: {{ $article->price }}</h4>
                    <h5>{{ __('ui.Description') }}:</h5>
                    <p>{{ $article->desc }}</p>
                    <div>
                        <a href="#" class="btn btn-success mb-3">Compra Ora
                            <i class="fa-solid fa-cart-shopping"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
