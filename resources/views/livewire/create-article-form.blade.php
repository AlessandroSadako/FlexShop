<div class="container p-3 my-3">
    @if ($message)
        <div class="alert alert-success w-25 m-auto text-center fs-5">
            {{ $message }}
        </div>
    @endif
    <form class="container d-flex flex-column justify-content-center p-5 borderbox" wire:submit="store">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">{{ __('ui.Title') }}</label>
            <input type="text" class="form-control borderboxtext" wire:model="title">
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">{{ __('ui.Price') }}</label>
            <input type="number" step="0.01" class="form-control borderboxtext" wire:model="price">
            @error('price')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">{{ __('ui.Description') }}</label>
            <textarea class="form-control borderboxtext" wire:model="desc"></textarea>
            @error('desc')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3 d-flex justify-content-center ">
            <select class="borderboxtext" id="category" wire:model="category">
                <option value="" disabled selected>-- {{ __('ui.selectTheCategory') }} --</option>
                @foreach ($categories as $category)
                    <option value={{ $category->id }}>{{ __('ui.' . $category->name) }}</option>
                @endforeach
            </select>
            @error('category')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="mb-3">
            <label for="images" class="form-label">{{ __('ui.uploadImages') }}</label>
            <input type="file" id="images" class="form-control borderboxtext @error('temporary_images.*') is-invalid @enderror"
                wire:model.live="temporary_images" multiple>

            @error('temporary_images.*')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- @if (!empty($images))
            <div class="row mt-3">
                @foreach ($images as $key => $image)
                    <div class="col-md-3 mb-3">
                        <div class="preview-image"
                            style="width: 100%; height: 200px; background-size: cover; background-position: center; background-image: url('{{ $image->temporaryUrl() }}');">
                        </div>
                    </div>
                @endforeach
            </div>
        @endif --}}

        <p>{{ __('ui.photoPreview') }}:</p>
        <div class="row border-custom rounded shadow py-4 ">
            @foreach ($images as $key => $image)
                <div class="col d-flex flex-column align-items-center my-2">
                    <div class="img-preview mx-auto shadow rounded"
                        style="background-image: url('{{ $image->temporaryUrl() }}');">
                    </div>
                    <button type="button" class="btn btn-danger mt-1" wire:click="removeImage({{ $key }})">
                        X
                    </button>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center">
            <button type="submit" class="btn customgreenbtm mt-3">{{ __('ui.putUpForSales') }}!</button>
        </div>
    </form>
</div>
