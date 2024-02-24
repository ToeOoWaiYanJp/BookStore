<div class="col-6 col-md-6 col-lg-3 px-1 px-xl-3">
    <div
        class="text-center py-0 py-md-3 shadow-sm rounded-3 border-top bg-secondary-subtle border-bottom border-warning border-3 border-opacity-75">
        <div class="py-2 px-2 px-md-4 mb-1 mb-md-3">
            <img src="{{$author->getAuthorImage()}}"
                class="rounded-circle w-100 author-profile-img border border-dark border-3 border-opacity-10"
                alt="">
        </div>
        <h5 class="fw-bold author-profile-name">{{$author->name}}</h5>
        <div class="d-flex justify-content-around gap-2 px-2 px-md-1">
            <div class="d-flex flex-column">
                <span class="fw-bold fs-5 author-profile-info">{{count($author->categories)}}</span>
                <small class="author-profile-desc text-secondary fw-bold">Categories</small>
            </div>
            <div class="d-flex flex-column">
                <span class="fw-bold fs-5 author-profile-info">{{count($author->books)}}</span>
                <small class="author-profile-desc text-secondary fw-bold">Books out</small>
            </div>
        </div>
        <a href="{{route('user.author.show',$author->id)}}" class="my-3 btn btn-warning opacity-75 fw-bold"><small>View
                Details >></small></a>
    </div>
</div>