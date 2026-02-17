<x-layout>
    <div class="min-vh-100 my-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                {{-- inizio form --}}
                <div class="col-9 formslog my-5">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form class=" my-5" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input name="email" type="email" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">{{ __('ui.Password') }}</label>
                            <input name="password" type="password" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('ui.Login') }}</button>
                        <a href="{{ route('register') }}" class="btn btn-success">{{ __('ui.Register') }}</a>
                    </form>
                </div>
                {{-- fine form --}}
            </div>
        </div>
    </div>
    <div class="min-vh-100 my-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                {{-- inizio form --}}
                <div class="col-9 formsreg my-5">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form class="my-5" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">{{ __('ui.Username') }}</label>
                            <input type="text" class="form-control" name="name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('ui.Password') }}</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('ui.PasswordConfirm') }}</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('ui.Register') }}</button>
                        <a href="{{ route('login') }}" class="btn btn-success">{{ __('ui.Login') }}</a>
                    </form>
                </div>
                {{-- fine form --}}
            </div>
        </div>
    </div>
</x-layout>
