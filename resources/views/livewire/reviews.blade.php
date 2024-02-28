<div>
    <h5 class="mb-4" id="reviewsection">People's opinions on this book: </h5>
    <div class="row my-2">
        <div class="col-md-8">
            <div class="row mb-5 mb-md-0">
                @if (count($reviews) > 0)
                    @foreach ($reviews as $review)
                        @include('User.Shared.reviews.review')
                    @endforeach
                    <div class="d-flex justify-content-end align-items-center">
                        {{ $reviews->links() }}
                    </div>
                @else
                    <div class="d-flex justify-content-center">
                        <p class="mb-0">There are no reviews. Review now.</p>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-4">
            <form wire:submit='createReview' class="d-flex flex-column gap-3 border p-3 rounded shadow bg-light">
                <p class="fw-bold text-muted">Share your opinion:</p>
                <div class="d-flex gap-2" style="cursor: default;">
                    @for ($i = 1; $i <= $rating; $i++)
                        <div class="position-relative px-1">
                            <input wire:click='giveRating({{ $i }})' type="radio" name="rating"
                                class="invisible" id="star{{ $i }}" value="{{ $i }}"
                                onclick="starFunction({{ $i }})">
                            <label for="star{{ $i }}" class="position-absolute top-0 start-0"><i
                                    class="fa-solid fa-star fs-5" id="star{{ $i }}_icon" style="color: rgb(255, 213, 0);"></i></label>
                        </div>
                    @endfor
                    @for ($i = $rating+1; $i <= 5; $i++)
                        <div class="position-relative px-1">
                            <input wire:click='giveRating({{ $i }})' type="radio" name="rating"
                                class="invisible" id="star{{ $i }}" value="{{ $i }}"
                                onclick="starFunction({{ $i }})">
                            <label for="star{{ $i }}" class="position-absolute top-0 start-0"><i
                                    class="fa-solid fa-star fs-5" id="star{{ $i }}_icon"></i></label>
                        </div>
                    @endfor
                    @error('rating')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                </div>
                <textarea wire:model.live='description' class="form-control bg-secondary-subtle" name="description" id=""
                    cols="30" rows="5" placeholder="Your review.."></textarea>
                @error('description')
                    <p class="text-danger mb-0">{{ $message }}</p>
                @enderror
                <input type="submit" class="btn btn-primary mt-4" value="Post Review">
            </form>
        </div>
    </div>
</div>
