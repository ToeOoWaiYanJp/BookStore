<?php

namespace App\Models\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = "reviews";

    protected $fillable = [
        'user_id',
        'rating',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRating()
    {
        $star = '';
        for ($i = 0; $i < $this->rating; $i++) {
            $star .= "<i class='fa-solid fa-star' style='color: #ffd500;'></i>";
        }
        for ($i = $this->rating; $i < 5; $i++) {
            $star .= "<i class='fa-solid fa-star'></i>";
        }
        return $star;
    }

}
