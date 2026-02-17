<footer class="my-4 p-4">
    <ul class="nav justify-content-center border-top mb-3">
        <li class="nav-item"><a href="{{ route('home') }}" class="nav-link px-2 text-color">Home</a></li>
        <li class="nav-item"><a href="{{ route('article.index') }}"
                class="nav-link px-2 text-color">{{ __('ui.Ads') }}</a></li>
        <li class="nav-item"><a href="{{ route('revisor.request') }}"
                class="nav-link px-2 text-color">{{ __('ui.Collaborate') }}</a></li>
    </ul>
    <p class="text-center m-0">© <?= date('Y') !== '2025' ? date('Y') : '2025' ?> FlexShop</p>
</footer>
