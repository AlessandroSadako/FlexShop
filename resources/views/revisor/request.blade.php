<x-layout>
    <div class="title-custom container">
        <h1 class="display-1 text-center my-5 title">{{ __('ui.Collaborate') }}</h1>
    </div>
    <div class="">
        <div class="container borderbox my-5 p-5 pt-0">
            <div class="row">
                <form class="border-shadow" method="POST" action="{{ route('revisor.submit') }}">
                    @csrf
                    <div class="mt-5 rounded">
                        <div class="mb-3">
                            <label class="form-label">{{ __('ui.nameSurname') }}</label>
                            <input type="text" class="form-control borderboxtext" name="name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('ui.aboutYou') }}</label>
                            <textarea name="body" class="form-control borderboxtext" cols="30" rows="10"></textarea>
                        </div>
                        <button type="submit" class="btn customgreenbtm">{{ __('ui.Apply') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
