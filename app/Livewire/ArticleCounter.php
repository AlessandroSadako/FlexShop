<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;

class ArticleCounter extends Component
{
    public $count;

    protected $listeners = ['articleCreated' => 'counterUpdate'];

    public function mount()
    {
        $this->counterUpdate();
    }

    public function counterUpdate()
    {
        $this->count = Article::where('is_accepted', null)->count();
    }

    public function render()
    {
        return view('livewire.article-counter', ['count' => $this->count]);
    }
}
