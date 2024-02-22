<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    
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

    public function author() {
        return $this->belongsTo(Author::class);
    }

    public function categories() {
        return $this->belongsToMany(Category::class);
    }

    public function getBookCover() {
        return asset('storage/'.$this->image);
    }

    public function getPDF() {
        return public_path('storage/'.$this->pdf);
    }
}
