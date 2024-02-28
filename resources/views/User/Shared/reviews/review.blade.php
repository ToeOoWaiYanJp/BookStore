<div wire:key='{{ $review->id }}' class="col-md-6 mb-3">
    <div class="p-3 border border-dark-subtle rounded bg-light">
        <div class="d-flex align-items-center gap-3 position-relative">
            <img src="{{ $review->user->getImage() }}" class="review-profile" alt="">
            <div>
                <span class="fw-bold">{{ $review->user->username }}</span><br>
                <small>{{ $review->created_at->diffForHumans() }}</small>
                @if ($editReviewID === $review->id)
                    <div class="d-flex">
                        @for ($i = 1; $i <= $newRating; $i++)
                            <div class="position-relative px-2">
                                <input wire:click.prevent='setRating({{ $i }})' type="radio" name="rating"
                                    class="invisible" id="star{{ $i }}" value="{{ $i }}"
                                    onclick="starFunction({{ $i }})">
                                <label for="star{{ $i }}" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star{{ $i }}_icon"
                                        style="color: rgb(255, 213, 0);"></i></label>
                            </div>
                        @endfor
                        @for ($i = $newRating + 1; $i <= 5; $i++)
                            <div class="position-relative px-2">
                                <input wire:click.prevent='setRating({{ $i }})' type="radio"
                                    name="rating" class="invisible" id="star{{ $i }}"
                                    value="{{ $i }}" onclick="starFunction({{ $i }})">
                                <label for="star{{ $i }}" class="position-absolute top-0 start-0"><i
                                        class="fa-solid fa-star fs-5" id="star{{ $i }}_icon"></i></label>
                            </div>
                        @endfor
                    </div>
                @else
                    <div>
                        {!! $review->getRating() !!}
                    </div>
                @endif
            </div>
            @auth
                @if (auth()->id() === $review->user_id)
                    <div class="position-absolute end-0 top-0">
                        <button wire:click.prevent='editReview({{ $review->id }})'
                            class="bg-transparent border-0 text-primary mx-1"><i
                                class="fa-solid fa-pen-to-square"></i></button>
                        <button wire:click.prevent='delete({{$review->id}})' class="bg-transparent border-0 text-danger mx-1"><i class="fa-solid fa-trash"></i></button>
                    </div>
                @endif
            @endauth
        </div>
        <hr>
        <small>
            @if ($editReviewID === $review->id)
                <textarea wire:model.live='newDescription' class="form-control bg-secondary-subtle" id="" cols="30"
                    rows="5" placeholder="Your review.."></textarea>
                @error('newDescription')
                    <p class="my-1 text-danger">{{$message}}</p>
                @enderror
                <div class="d-flex mt-2">
                    <button wire:click.prevent='update({{$review->id}})' class="btn btn-info text-white mx-2">Update</button>
                    <button wire:click.prevent='cancel' class="btn btn-danger mx-2">Cancel</button>
                </div>
            @else
                {{ $review->description }}
            @endif
        </small>
    </div>
</div>
