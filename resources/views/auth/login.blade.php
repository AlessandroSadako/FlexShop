<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- FONTS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Edu+NSW+ACT+Cursive:wght@400..700&family=Heebo:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    {{-- Import Bootsrtap e My CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])



</head>

<body>
    <div>
        <x-nav />
        <div class="min-vh-100 d-flex align-items-center div-logreg">

            <div class="container-logreg mt-5" id="container-logreg">
                <div class="form-container-logreg sign-up">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <h1>{{ __('ui.Register') }}</h1>
                        <input type="text" placeholder="{{__('ui.Name')}}" name="name" />
                        <input type="email" placeholder="Email" name="email" />
                        <input type="password" placeholder="{{__('ui.Password')}}" name="password" />
                        <input type="password" placeholder="{{__('ui.PasswordConfirm')}}" name="password_confirmation" />
                        <button type="submit">{{ __('ui.Register') }}</button>
                    </form>
                </div>

                <div class="form-container-logreg sign-in">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <h1>{{ __('ui.Login') }}</h1>
                        <input type="email" placeholder="Email" name="email" />
                        <input type="password" placeholder="Password" name="password" />
                        <button type="submit">{{ __('ui.Login') }}</button>
                    </form>
                </div>

                <div class="toggle-container-logreg">
                    <div class="toggle">
                        <div class="toggle-panel toggle-left">
                            <h1 class="title-form btnHidden">{{__('ui.welcomeBack')}}!</h1>
                            <p class="btnHidden">{{__('ui.enterPersonalDetails')}}</p>
                            <button class="hidden" id="login">{{ __('ui.Login') }}</button>
                        </div>
                        <div class="toggle-panel toggle-right">
                            <h1 class="title-form">{{__('ui.helloFriend')}}!</h1>
                            <p>
                                {{__('ui.registerPersonalDetails')}}
                            </p>
                            <button class="hidden" id="register">{{ __('ui.Register') }}</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <x-footer />
    </div>
</body>

</html>
