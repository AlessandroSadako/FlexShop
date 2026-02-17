<form action="{{ route('setLocale', $lang) }}" class="d-inline" method="POST">
    @csrf
    <button class="langCustom" type="submit">
        <img src="{{ asset('vendor/blade-flags/language-' . $lang . '.svg') }}" width="25" height="25"
            alt="">
    </button>
</form>
