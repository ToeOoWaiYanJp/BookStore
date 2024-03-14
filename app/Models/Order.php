<?php

namespace App\Models;

use App\Models\Admin\Book;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'country',
        'township',
        'address',
        'zip_code',
        'email',
        'phone',
        'discount_code',
        'total',
        'payment',
        'paid',
        'session_id',
        'delivery_option'
    ];

    public function books() {
        return $this->belongsToMany(Book::class)->withPivot('format', 'quantity');;
    }

    public function giftCards() {
        return $this->belongsToMany(GiftCard::class);
    }
}
