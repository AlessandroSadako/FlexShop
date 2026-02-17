<?php

namespace App\Livewire;

use App\Jobs\GoogleVisionLabelImage;
use App\Jobs\GoogleVisionSafeSearch;
use App\Jobs\RemoveFaces;
use App\Models\Article;
use Livewire\Component;
use App\Jobs\ResizeImage;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CreateArticleForm extends Component
{
    use WithFileUploads;

    #[Validate("required|min:3")]
    public $title;

    #[Validate("required|numeric")]
    public $price;

    #[Validate("required|min:10")]
    public $desc;

    #[Validate("required")]
    public $category = "";

    public $images = [];

    public $temporary_images;

    public $article;

    public $message;

    public function store()
    {
        $this->validate();

        $this->article = Article::create([
            "title" => $this->title,
            "price" => $this->price,
            "desc" => $this->desc,
            "category_id" => $this->category,
            "user_id" => Auth::id()
        ]);

        if (count($this->images) > 0) {
            foreach ($this->images as $image) {
                $newFileName = "articles/{$this->article->id}";
                $newImage = $this->article->images()->create(['path' => $image->store($newFileName, 'public')]);
                // dispatch(new ResizeImage($newImage->path, 500, 500));
                // dispatch(new GoogleVisionSafeSearch($newImage->id));
                // dispatch(new GoogleVisionLabelImage($newImage->id));

                RemoveFaces::withChain([
                    new ResizeImage($newImage->path, 500, 500),
                    new GoogleVisionSafeSearch($newImage->id),
                    new GoogleVisionLabelImage($newImage->id)
                ])->dispatch($newImage->id);
            }
            File::deleteDirectory(storage_path('app/livewire-tmp'));
        }

        session()->flash('success', 'Articolo creato, attendi la conferma di un revisore');

        $this->cleanForm();

        $this->reset();

        $this->message = 'Articolo creato, attendi la conferma di un revisore';

        $this->dispatch('articleCreated');
    }

    public function render()
    {
        return view('livewire.create-article-form');
    }

    public function updatedTemporaryImages()
    {
        if ($this->validate([
            'temporary_images.*' => 'image|max:1024',
            'temporary_images' => 'max:6'
        ])) {
            foreach ($this->temporary_images as $image) {
                $this->images[] = $image;
            }
        }
    }

    public function removeImage($key)
    {
        if (in_array($key, array_keys($this->images))) {
            unset($this->images[$key]);
        }
    }

    protected function cleanForm()
    {
        $this->title = '';
        $this->desc = '';
        $this->category = '';
        $this->price = '';
        $this->images = [];
    }
}
