<div class="col-md-3 text-light border-end border-2 border-light border-opacity-10 pe-5 py-2">
    <h5 class="text-warning">My GiftCodes</h5>
    <div class="mt-3 mb-4">
        <select wire:model.live='filter' name="" id="" class="form-select bg-dark text-secondary border-0">
            <option value="all">All</option>
            <option value="redeemed">Redeemed</option>
            <option value="avaliable">Available</option>
        </select>
    </div>
    <ul class="list-unstyled">
        @if (!empty($giftCards))
            @foreach ($giftCards as $giftCard)
                <li class="mb-3 pb-2 border-bottom border-light border-opacity-10">
                    <p class="mb-0">{{ $giftCard->code }}</p>
                    <small class="text-secondary">from {{ $giftCard->from() }}</small>
                </li>
            @endforeach
        @endif
    </ul>
</div>
