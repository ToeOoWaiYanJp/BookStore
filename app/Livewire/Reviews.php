<?php

namespace App\Livewire;

use App\Models\Admin\Book;
use App\Models\User\Review;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Reviews extends Component
{
    use WithPagination;

    protected $preserveQueryString = ['page'];

    protected $preserveScroll = true;
    public $book;

    #[Rule('required')]
    public $description;

    #[Rule('required')]
    public $rating;

    public $editReviewID;

    #[Rule('required')]
    public $newDescription;

    public $newRating;

    public function mount(Book $book)
    {
        $this->book = $book;
    }
    public function render()
    {
        return view('livewire.reviews', [
            'reviews' => $this->book->reviews()->latest()->paginate(4),
        ]);
    }

    public function giveRating($rating)
    {
        $this->rating = $rating;
    }

    public function createReview()
    {
        if(Auth::check()) {
            $this->validate(['rating' => 'required','description' => 'required']);
            $review = Review::create([
                'user_id' => auth()->id(),
                'rating' => $this->rating,
                'description' => $this->description
            ]);
            $this->book->reviews()->attach($review->id);
            $this->reset('rating','description');
        }else {
            return redirect()->route('user.login');
        }

        // $this->book->reviews()->attach()
    }

    public function editReview(Review $review)
    {
        $this->editReviewID = $review->id;
        $this->newDescription = $review->description;
        $this->newRating = $review->rating;
    }

    public function setRating($rating)
    {
        $this->newRating = $rating;
    }

    public function update(Review $review)
    {
        $this->validateOnly('newDescription');
        $review->description = $this->newDescription;
        $review->rating = $this->newRating;
        $review->save();
        $this->cancel();
    }

    public function cancel()
    {
        $this->reset('editReviewID', 'newDescription', 'newRating');
    }

    public function delete(Review $review)
    {
        $this->book->reviews()->detach($review->id);
        $review->delete();
    }
}
