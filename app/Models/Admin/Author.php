<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $table = "authors";

    protected $fillable = [
        'name',
        'description',
        'image'
    ];

    public function books() {
        return $this->hasMany(Book::class);
    }
    
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function getAuthorImage() {
        return asset('storage/'.$this->image);
    }
}
