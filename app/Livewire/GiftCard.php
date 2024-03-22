<?php

namespace App\Livewire;

use App\Models\GiftCard as ModelsGiftCard;
use Livewire\Component;

class GiftCard extends Component
{
    public $filter;

    public function render()
    {
        $query = ModelsGiftCard::where('to',auth()->user()->email)->where('paid',true);
        if($this->filter === "redeemed") {
            $query->where('used',true);
        }elseif($this->filter === "avaliable") {
            $query->where("used",false);
        }
        $giftCards = $query->get();
        return view('livewire.gift-card',compact('giftCards'));
    }
}
