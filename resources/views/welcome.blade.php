<x-layout>
    @if (session()->has('errorMessage'))
        <div class="alert alert-danger w-25 m-auto text-center fs-5 mt-3">
            {{ session('errorMessage') }}
        </div>
    @elseif (session()->has('successMessage'))
        <div class="alert alert-success w-25 m-auto text-center fs-5 mt-3">
            {{ session('successMessage') }}
        </div>
    @endif

    <header class="headerimgcustom">
        <div class="title-custom">
            <h1 class="display-1 text-center my-5 marginCustom title">FlexShop</h1>
        </div>

        <div class="container searchContainer row justify-content-around rounded">

            {{-- FORM CERCA --}}
            <form class="searchCustom d-flex align-items-center col-12 col-md-6 p-0" role="search"
                action="{{ route('article.search') }}" method='GET'>

                <input class="form-control mb-3 w-100" name="query" type="search"
                    placeholder="{{ __('ui.Search') }}..." aria-label="Search" />
                <button class="btn btn-outline-success mb-3 me-0 me-md-3 searchBtn " id="basic-addon2" type="submit">
                    <i class="fa-solid fa-search"></i>
                </button>

            </form>

            {{-- SEZIONE TUTTI GLI ARTICOLI A TENDINA --}}

            <div class="col-12 col-md-6 btn-group d-flex justify-content-between align-items-center mb-3 p-0">
                <button class="btnCustom dropdown-toggle w-100 allCategories rounded text-truncate" data-bs-toggle="dropdown">
                    {{ __('ui.chooseCategories') }}
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                {{-- <button type="button" class="btnCustom p-0 dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false" aria-label="Apri menu categorie">
                        <i class="fa-solid fa-chevron-down text-white"></i>
                    </button> --}}

                <ul class="dropdown-menu dropdown-menu-end">
                    @foreach ($categories as $category)
                        <li>
                            <a class="dropdown-item"
                                href="{{ route('article.byCategory', ['category' => $category]) }}">
                                {{ __('ui.' . $category->name) }}
                            </a>
                        </li>
                        @if (!$loop->last)
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <a class="btn btnCustom3 text-uppercase col-12 mt-3"
                href="{{ route('article.create') }}">{{ __('ui.inserisciAnnuncio') }} <i
                    class="fa-solid fa-plus"></i></a>
        </div>
    </header>
    {{-- main --}}
    <main class="container d-flex flex-column align-items-center my-5">
        <h1 class=" text-center display-4 h1bestseller">Best Seller</h1>
        <div class="scroller">
            <ul class="taglist scroller_inner px-3 text-white text-center">
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-shirt"></i>
                    {{ __('ui.Abbigliamento') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-ring"></i>
                    {{ __('ui.Accessori') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-dog"></i>
                    {{ __('ui.Animali Domestici') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-house"></i>
                    {{ __('ui.Casa e Giardinaggio') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-desktop"></i>
                    {{ __('ui.Elettronica') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-gamepad"></i>
                    {{ __('ui.Giocattoli') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-book"></i>
                    {{ __('ui.Libri e Riviste') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-car"></i>
                    {{ __('ui.Motori') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-notes-medical"></i>
                    {{ __('ui.Salute e Bellezza') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-volleyball"></i>
                    {{ __('ui.Sport') }} 
                </li>
            </ul>

            <ul class=" taglist scroller_inner px-3 text-center text-white animation-delay">
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-shirt"></i>
                    {{ __('ui.Abbigliamento') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-ring"></i>
                    {{ __('ui.Accessori') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-dog"></i>
                    {{ __('ui.Animali Domestici') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-house"></i>
                    {{ __('ui.Casa e Giardinaggio') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-desktop"></i>
                    {{ __('ui.Elettronica') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-gamepad"></i>
                    {{ __('ui.Giocattoli') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-book"></i>
                    {{ __('ui.Libri e Riviste') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-car"></i>
                    {{ __('ui.Motori') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-notes-medical"></i>
                    {{ __('ui.Salute e Bellezza') }} 
                </li>
                <li class="customtextcaro">
                    <i class="fa-solid custom fa-volleyball"></i>
                    {{ __('ui.Sport') }} 
                </li>
            </ul>
        </div>

    </main>

    <div class="row justify-content-center align-items-center card-container gap-5">
        @forelse ($articles as $article)
            <div class="row col-12 col-md-4 col-xl-2">
                <x-card-category :article="$article" />
            </div>
        @empty
            <div class="text-center">
                <h2>{{ __('ui.noArticles') }}</h2>
            </div>
        @endforelse
    </div>

</x-layout>
