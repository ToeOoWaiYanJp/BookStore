<?php

namespace App\Livewire;

use App\Models\Admin\Author;
use App\Models\Admin\Book;
use App\Models\Admin\Category;
use Livewire\Component;
use Livewire\WithPagination;

class ShopFilter extends Component
{
    use WithPagination;

    public $categoryFilter = [];

    public $authorFilter = [];

    public $ratingFilter;

    public $sortBy = '';

    public function render()
    {
        $query = Book::query()->whereNotNull('published_at');

        if (!empty($this->categoryFilter)) {
            $query->whereHas('categories', function ($q) {
                $q->whereIn('name', $this->categoryFilter);
            });
        }

        if (!empty($this->authorFilter)) {
            $query->whereIn('author_id', collect($this->authorFilter)->pluck('id'));
        }

        if (!empty($this->ratingFilter)) {
            $query->where('rating', $this->ratingFilter);
        }

        if ($this->sortBy === 'price_low_high') {
            $query->orderBy('price', 'asc');
        } elseif ($this->sortBy === 'price_high_low') {
            $query->orderBy('price', 'desc');
        } elseif ($this->sortBy === 'name_a_z') {
            $query->orderBy('name', 'asc');
        } elseif ($this->sortBy === 'name_z_a') {
            $query->orderBy('name', 'desc');
        }

        $query->orderBy('created_at','desc');

        $books = $query->paginate(9);


        $categories = Category::select('name')->get();
        $authors = Author::select(['name', 'id'])->get();
        return view('livewire.shop-filter', compact('books', 'categories', 'authors'));
    }

    public function addCategoryFilter($name)
    {
        if (!in_array($name, $this->categoryFilter)) {
            $this->categoryFilter[] = $name;
        }
    }

    public function removeCategoryFilter($name)
    {
        $this->categoryFilter = array_filter($this->categoryFilter, function ($category) use ($name) {
            return $category !== $name;
        });
    }

    public function addAuthorFilter(Author $author)
    {
        if (!in_array($author, $this->authorFilter)) {
            $this->authorFilter[] = $author;
        }
    }

    public function removeAuthorFilter(Author $deleteAuthor)
    {
        $this->authorFilter = array_filter($this->authorFilter, function ($author) use ($deleteAuthor) {
            return $author->id !== $deleteAuthor->id;
        });
    }

    public function addRatingFilter($rating)
    {
        $this->ratingFilter = $rating;
    }

    public function removeRatingFilter()
    {
        $this->reset(['ratingFilter']);
    }

    public function sortBy($option)
    {
        $this->sortBy = $option;
    }

    public function clearAllFilter()
    {
        $this->reset(['categoryFilter','authorFilter','ratingFilter']);
    }
}
