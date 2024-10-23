<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiftCard extends Model
{
    use HasFactory;

    protected $table = "gift_cards";

    protected $fillable = [
        'code',
        'from',
        'to',
        'amount',
        'description',
        'paid',
        'used'
    ];

    public function from() {
        $user = User::where('email',$this->from)->first();
        if($user) {
            return $user->username;
        } else {
            return $user->email;
        }
    }

}
