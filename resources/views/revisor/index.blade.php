<x-layout>
    @if (session()->has('message'))
        <div class="alert alert-warning w-25 m-auto text-center fs-5 mt-3">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('messageAccept'))
        <div class="alert alert-success w-25 m-auto text-center fs-5 mt-3">
            {{ session('messageAccept') }}
        </div>
    @elseif (session()->has('messageReject'))
        <div class="alert alert-danger w-25 m-auto text-center fs-5 mt-3">
            {{ session('messageReject') }}
        </div>
    @endif
    <h1 class="display-1 text-center my-5 title">{{ __('ui.revisorTitle') }}</h1>
    @if ($article_to_check)
        <div class="container">
            <div class="row hCustom justify-content-center py-5">
                <div class="col-12 col-md-6 mb-3">
                    <form class="d-flex justify-content-center" method="POST" action="{{ route('revisor.undoLast') }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-warning my-5">
                            <i class="fa-solid fa-arrow-rotate-left"></i>
                            {{ __('ui.undoLastAction') }}
                        </button>
                    </form>

                    <div id="carouselExample" class="carousel slide d-flex justify-content-center">
                        <div class="carousel-inner carouselCustom">
                            @if ($article_to_check->images->count() > 0)
                                @foreach ($article_to_check->images as $key => $image)
                                    <div class="carousel-item @if ($key == 0) active @endif">
                                        <div class="row justify-content-center">
                                            <div class="col-md-12 carouselDimensions">
                                                <img src="{{ $image->getUrl(500, 500) }}"
                                                    alt="Immagine {{ $key + 1 }} di {{ $article_to_check->title }}"
                                                    class="carousel-img-inner d-block w-100 shadow ">
                                            </div>
                                            <div class="col-md-12 d-flex align-items-center bg-light p-4">
                                                <div>
                                                    <h5>Labels</h5>
                                                    @if ($image->labels)
                                                        @foreach ($image->labels as $label)
                                                            #{{ $label }}
                                                        @endforeach
                                                    @else
                                                        <p class="fst-italic">No labels</p>
                                                    @endif
                                                </div>
                                                <div class="col-md-8 ps-3">
                                                    <div class="card-body">
                                                        <h5>Ratings</h5>
                                                        <div class="row justify-content-center">
                                                            <div class="col-2">
                                                                <div class="text-center mx-auto {{ $image->adult }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">adult</div>
                                                        </div>
                                                        <div class="row justify-content-center">
                                                            <div class="col-2">
                                                                <div
                                                                    class="text-center mx-auto {{ $image->violence }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">violence</div>
                                                        </div>
                                                        <div class="row justify-content-center">
                                                            <div class="col-2">
                                                                <div class="text-center mx-auto {{ $image->spoof }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">spoof</div>
                                                        </div>
                                                        <div class="row justify-content-center">
                                                            <div class="col-2">
                                                                <div class="text-center mx-auto {{ $image->racy }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">racy</div>
                                                        </div>
                                                        <div class="row justify-content-center">
                                                            <div class="col-2">
                                                                <div class="text-center mx-auto {{ $image->medical }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">medical</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="carousel-item active carousel-img">
                                    <img src="{{ asset('images/notAvailable.png') }}" alt="Not Available"
                                        class="carousel-img-inner d-block w-100 rounded shadow">
                                </div>
                            @endif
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
                </div>
                <div class="col-12 col-md-6 mb-3 hCustom text-center">
                    <h3 class=" fs-4 text-muted">{{ __('ui.' . $article_to_check->category->name) }}</h3>
                    <h2 class="display-5 fw-bold">{{ $article_to_check->title }}</h2>
                    <div class="d-flex flex-column justify-content-center h-75">
                        <h4 class="fw-bold">{{ __('ui.Price') }}: {{ $article_to_check->price }}</h4>
                        <h5>{{ __('ui.Description') }}:</h5>
                        <p>{{ $article_to_check->desc }}</p>
                        <div class="d-flex justify-content-center">
                            <form action="{{ route('revisor.accept', ['article' => $article_to_check]) }}"
                                method="POST">
                                @csrf
                                @method('patch')
                                <button class="btn btn-success me-3">{{ __('ui.Accept') }}</button>
                            </form>
                            <form action="{{ route('revisor.reject', ['article' => $article_to_check]) }}"
                                method="POST">
                                @csrf
                                @method('patch')
                                <button class="btn btn-danger">{{ __('ui.Reject') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center">
            <h2>{{ __('ui.noArticlesToRevise') }}</h2>
            <form method="POST" action="{{ route('revisor.undoLast') }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-warning my-5">
                    <i class="fa-solid fa-arrow-rotate-left"></i>
                    {{ __('ui.undoLastAction') }}
                </button>
            </form>
        </div>
    @endif
</x-layout>
