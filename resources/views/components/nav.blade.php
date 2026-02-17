<nav class="navbar navbar-expand-lg navCustom fixed-top mb-5 py-1">
    <div class="container-fluid p-0">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img class="logoCustom" src="{{ asset('images/faviconLightGreen.png') }}" alt="Logo FlexShop">
        </a>
        <button class="navbar-toggler btnCustom4" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon-custom"><i class="bi bi-list"></i></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <div class="me-auto">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a href="{{ route('article.index') }}"
                            class="link-nav dropdown-toggle">{{ __('ui.allArticles') }}</a>
                        <ul class="dropdown-menu start-50 translate-middle-x">
                            @foreach ($categories as $category)
                                <li><a class="dropdown-item"
                                        href="{{ route('article.byCategory', ['category' => $category]) }} ">{{ __('ui.' . $category->name) }}</a>
                                </li>
                                @if (!$loop->last)
                                    <hr class=" dropdown-divider">
                                @endif
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>

            <div>
                <ul class="navbar-nav ">
                    <li class="nav-item dropdown">
                        @if (app()->getLocale() === 'it')
                            <x-_locale lang="it" />
                            <ul class="dropdown-menu text-center">
                                <li class="dropdown-item d-flex flex-column">
                                    <x-_locale lang="en" class="navbar-brand" />
                                    <x-_locale lang="fr" class="navbar-brand" />
                                </li>
                            </ul>
                        @elseif (app()->getLocale() === 'en')
                            <x-_locale lang="en" />
                            <ul class="dropdown-menu text-center">
                                <li class=" dropdown-item d-flex flex-column">
                                    <x-_locale lang="it" class="navbar-brand" />
                                    <x-_locale lang="fr" class="navbar-brand" />
                                </li>
                            </ul>
                        @elseif (app()->getLocale() === 'fr')
                            <x-_locale lang="fr" />
                            <ul class="dropdown-menu text-center">
                                <li class=" dropdown-item d-flex flex-column">
                                    <x-_locale lang="it" class="navbar-brand" />
                                    <x-_locale lang="en" class="navbar-brand" />
                                </li>
                            </ul>
                        @endif
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="link-nav" href="{{ route('login') }}">{{ __('ui.LoginRegister') }}</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="link-nav" href="#" role="button" aria-expanded="false">
                                {{ __('ui.Hello') }}, {{ Auth::user()->name }}
                                <span><i class="fa-regular fa-circle-user"></i></span>
                            </a>
                            <ul class="dropdown-menu w-100">
                                @if (Auth::user()->is_revisor)
                                    <li class=" d-flex justify-content-center">
                                        <a class="dropdown-item" href="{{ route('revisor.index') }}">
                                            {{ __('ui.revisorZone') }}
                                            @livewire('article-counter')
                                        </a>

                                    </li>
                                    <hr class="dropdown-divider">
                                @endif
                                <li class="d-flex justify-content-center"><a class="dropdown-item"
                                        href="{{ route('article.create') }}">{{ __('ui.inserisciAnnuncio') }}
                                    </a>
                                </li>
                                <hr class="dropdown-divider">
                                <li class="d-flex justify-content-center">
                                    <form action="{{ route('logout') }}" method="post">
                                        @csrf
                                        <button type="submit" class=" btn btn-danger rounded mx-3">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
            </ul>
        </div>
    </div>
</nav>

<div class="spacer"></div>
