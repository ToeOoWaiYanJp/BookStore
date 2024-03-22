<?php

namespace App\Models\Admin;

use App\Models\Order;
use App\Models\User\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // protected $with = [
    //     'author'
    // ];
    protected $fillable = [
        'name',
        'price',
        'status',
        'promotion',
        'discount',
        'stock',
        'published_at',
        'pages',
        'language',
        'description',
        'dimension',
        'author_id',
        'pdf',
        'image',
    ];

    public function orders() {
        return $this->belongsToMany(Order::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function reviews()
    {
        return $this->belongsToMany(Review::class);
    }

    public function getBookCover()
    {
        return asset('storage/' . $this->image);
    }

    public function getBookRating()
    {
        $total_reviews = count($this->reviews);
        if ($total_reviews > 0) {
            $total_stars = 0;
            foreach ($this->reviews->pluck('rating') as $star) {
                $total_stars += $star;
            }
            $book_rating = round($total_stars / $total_reviews);
            $star = "";
            for ($i = 0; $i < $book_rating; $i++) {
                $star .= "<i class='fa-solid fa-star' style='color: #ffd500;'></i>";
            }
            for ($i = $book_rating; $i < 5; $i++) {
                $star .= "<i class='fa-solid fa-star'></i>";
            }
            return $star;
        } else {
            $star = "";
            for ($i = 0; $i < 5; $i++) {
                $star .= "<i class='fa-solid fa-star'></i>";
            }
            return $star;
        }
    }

    public function getBookPrice()
    {
        if(isset($this->promotion)) {
            return $this->price - ($this->price * ($this->discount / 100));
        } else {
            return $this->price;
        }
    }

    public function getPDF()
    {
        return public_path('storage/' . $this->pdf);
    }

    public function avaliable()
    {
        return $this->stock > 0 ? true : false;
    }
}
