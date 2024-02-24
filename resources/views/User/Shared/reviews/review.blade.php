<div class="col-md-6 mb-3">
    <div class="p-3 border border-dark-subtle rounded bg-light">
        <div class="d-flex align-items-center gap-3">
            <img src="{{$review->user->getImage()}}" class="review-profile" alt="">
            <div>
                <span class="fw-bold">{{$review->user->username}}</span><br>
                <small>{{$review->created_at->diffForHumans()}}</small>
                <div>
                    {!! $review->getRating() !!}
                </div>
            </div>
        </div>
        <hr>
        <small>
            {{$review->description}}
        </small>
    </div>
</div>