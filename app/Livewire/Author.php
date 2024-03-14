<?php

namespace App\Livewire;

use App\Http\Middleware\Admin;
use App\Models\Admin\Author as AdminAuthor;
use Livewire\Component;

class Author extends Component
{
    public $author;
    public function render()
    {
        $query = AdminAuthor::query()->latest();
        if(!empty($this->author)) {
            $query->where('name','like',"%".$this->author."%");
        }
        $authors = $query->paginate(12);
        return view('livewire.author',compact('authors'));
    }
}
