<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 bg-white px-3 pt-4 pb-5 d-none d-md-block">
            <select wire:model.live="sortBy" class="form-select mb-4">
                <option value="" selected disabled>Sort By:<i class="fa-solid fa-sort ms-2"></i></option>
                <option value="price_low_high">Price (Low to High)</option>
                <option value="price_high_low">Price (High to Low)</option>
                <option value="name_a_z">Name (A to Z)</option>
                <option value="name_z_a">Name (Z to A)</option>
            </select>
            <div class="d-flex flex-column gap-2 mb-4 vertical-scroll" style="overflow-y:scroll; height: 35vh;">
                <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2 position-sticky top-0 bg-light-subtle">Category<i
                        class="fa-solid fa-list ms-2"></i></h6>
                @if (!empty($categories))
                    @foreach ($categories as $category)
                        <a href="javascript:void(0)" wire:click="addCategoryFilter('{{ $category->name }}')"
                            class="filter-links text-decoration-none text-secondary fw-bold">{{ $category->name }}</a>
                    @endforeach
                @endif
            </div>
            <div class="d-flex flex-column gap-2 mb-4 vertical-scroll" style="overflow-y:scroll; height: 35vh;">
                <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2 position-sticky top-0 bg-light-subtle">Author<i
                        class="fa-solid fa-person ms-2"></i></h6>
                @if (!empty($authors))
                    @foreach ($authors as $author)
                        <a href="javascript:void(0)" wire:click="addAuthorFilter({{ $author->id }})"
                            class="filter-links text-decoration-none text-secondary fw-bold">{{ $author->name }}</a>
                    @endforeach
                @endif
            </div>
            <div class="d-flex flex-column gap-2">
                <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Filter by Rating: <i
                        class="fa-solid fa-star"></i></h6>
                <a href="javascript:void(0)" wire:click="addRatingFilter(5)" class="text-decoration-none text-dark">
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                </a>
                <a href="javascript:void(0)" wire:click="addRatingFilter(4)" class="text-decoration-none text-dark">
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                </a>
                <a href="javascript:void(0)" wire:click="addRatingFilter(3)" class="text-decoration-none text-dark">
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                </a>
                <a href="javascript:void(0)" wire:click="addRatingFilter(2)" class="text-decoration-none text-dark">
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                </a>
                <a href="javascript:void(0)" wire:click="addRatingFilter(1)" class="text-decoration-none text-dark">
                    <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                    <i class="fa-solid fa-star opacity-75"></i>
                </a>
            </div>
        </div>
        <div class="col-md-9 p-0 ps-md-3">
            <div class="w-100 position-relative mt-2">
                <h5 class="fw-bold position-absolute start-0 mt-3 ms-3">All Products</h5>

                <!-- Modal Pop-up start -->

                <!-- Add to Cart Choose Modal -->

                <div class="modal fade" id="chooseModal" tabindex="-1" aria-labelledby="chooseModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content text-center">
                            <div class="modal-body pb-1 pt-3 fw-bold">
                                <p class="mt-4">Choose the format that you would like to purchase..</p>
                                <form action="#" method="post">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="bookFormat"
                                            id="inlineRadio1" value="option1" checked>
                                        <label class="form-check-label" for="inlineRadio1">Hard Copy</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="bookFormat"
                                            id="inlineRadio2" value="option2">
                                        <label class="form-check-label" for="inlineRadio2">Ebook</label>
                                    </div>
                                    <div class="modal-footer d-flex justify-content-center">
                                        <button type="submit" class="btn btn-warning px-4 py-1 fw-bold">Choose
                                            Format</button>
                                        <button type="button" class="btn btn-danger px-4 py-1"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Success Modal -->
                <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content text-center">
                            <div class="modal-body pb-1 pt-3 fw-bold">
                                <h1 id="successModalLabel"><i
                                        class="fa-solid fa-check border border-3 border-dark bg-warning rounded-circle p-3"></i>
                                </h1>
                                <p class="mt-4">Product Has Been Added to Cart!</p>
                            </div>
                            <div class="modal-footer mx-auto">
                                <button type="button" class="btn btn-warning px-4 py-1 fw-bold opacity-75"
                                    data-bs-dismiss="modal">OK</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Failed Modal -->
                <div class="modal fade" id="failedModal" tabindex="-1" aria-labelledby="failedModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content text-center">
                            <div class="modal-body pb-1 pt-3 fw-bold">
                                <h1 id="failedModalLabel"><i
                                        class="fa-solid fa-xmark border border-3 border-dark bg-warning rounded-circle py-3 px-4"></i>
                                </h1>
                                <p class="mt-4">Product is already in the Cart!</p>
                            </div>
                            <div class="modal-footer mx-auto">
                                <button type="button" class="btn btn-warning px-4 py-1 fw-bold opacity-75"
                                    data-bs-dismiss="modal">OK</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--  -->
                <div class="modal fade" id="successWishlist" tabindex="-1" aria-labelledby="successModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content text-center">
                            <div class="modal-body pb-1 pt-3 fw-bold">
                                <h1 id="successModalLabel"><i
                                        class="fa-solid fa-check border border-3 border-dark bg-warning rounded-circle p-3"></i>
                                </h1>
                                <p class="mt-4">Product has been added to Wishlist!</p>
                            </div>
                            <div class="modal-footer mx-auto">
                                <button type="button" class="btn btn-warning px-4 py-1 fw-bold opacity-75"
                                    data-bs-dismiss="modal">OK</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal Pop-up end -->

                <div class="text-end d-block d-md-none">
                    <p class="w-100">
                        <span class="bg-light shadow-sm rounded fw-bold p-2 me-3" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false"
                            aria-controls="collapseExample">
                            <i class="fa-solid fa-filter fa-2x"></i>
                        </span>
                    </p>
                    <div class="collapse mb-4 pb-2 border-bottom shadow-sm" id="collapse4">
                        <div class="text-center d-flex flex-column justify-content-center align-items-center w-100">
                            <form action="">
                                <select name="" id="" class="form-select mb-4">
                                    <option value="">Sort By:<i class="fa-solid fa-sort ms-2"></i></option>
                                    <option value="">Price (Low to High)</option>
                                    <option value="">Price (High to Low)</option>
                                    <option value="">Name (A to Z)</option>
                                    <option value="">Name (Z to A)</option>
                                </select>
                            </form>
                            <div class="d-flex flex-column gap-2 mb-4">
                                <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Category<i
                                        class="fa-solid fa-list ms-2"></i></h6>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Adventure</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Comics</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Horror</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Programming</a>
                            </div>
                            <div class="d-flex flex-column gap-2 mb-4">
                                <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Filter by Price:<i
                                        class="fa-solid fa-tag ms-2"></i></h6>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">10-20</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">21-30</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">31-40</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">41-50</a>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Author<i
                                        class="fa-solid fa-person ms-2"></i></h6>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">James Gunn</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Bruno Mars</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Randy
                                    Orton</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">John Doe</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">Matt
                                    Murdock</a>
                                <a href="#"
                                    class="filter-links text-decoration-none text-secondary fw-bold">MoistCritikal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-md-4 mt-md-5 mb-4 px-3 d-flex gap-2 flex-wrap">
                @if (!empty($categoryFilter))
                    @foreach ($categoryFilter as $filter)
                        <div class=" bg-secondary bg-opacity-25 px-3 py-2 rounded-pill">
                            <small class="fw-bold">{{ $filter }}</small>
                            <button wire:click="removeCategoryFilter('{{ $filter }}')"
                                class="btn p-0 ms-1 text-danger fw-bold">x</button>
                        </div>
                    @endforeach
                @endif
                @if (!empty($authorFilter))
                    @foreach ($authorFilter as $filter)
                        <div class=" bg-secondary bg-opacity-25 px-3 py-2 rounded-pill">
                            <small class="fw-bold">{{ $filter->name }}</small>
                            <button wire:click="removeAuthorFilter({{ $filter->id }})"
                                class="btn p-0 ms-1 text-danger fw-bold">x</button>
                        </div>
                    @endforeach
                @endif
                @if (!empty($ratingFilter))
                    <div class=" bg-secondary bg-opacity-25 px-3 py-2 rounded-pill">
                        <small class="fw-bold">{{ $ratingFilter }} {{ $ratingFilter === 1 ? 'star' : 'stars' }}
                            rating</small>
                        <button wire:click="removeRatingFilter()" class="btn p-0 ms-1 text-danger fw-bold">x</button>
                    </div>
                @endif
                @if (!empty($categoryFilter) || !empty($authorFilter) || !empty($ratingFilter))
                    <div class="btn text-white btn-danger rounded-pill d-flex align-items-center"
                        wire:click="clearAllFilter()">
                        Clear All
                    </div>
                @endif
            </div>
            <div class="d-flex justify-content-center justify-content-md-start mb-4 border gap-3 flex-wrap">
                @if (!empty($books) && $books->count() > 0)
                    @foreach ($books as $book)
                        @include('User.Shared.books.shop-book')
                    @endforeach
                @else
                    <div class="d-flex mt-5 justify-content-center align-items-center w-100">Book not found</div>
                @endif
            </div>
            <div class="d-flex justify-content-center mb-3">
                <nav aria-label="Page navigation">
                    @if (!empty($books))
                        {{ $books->links() }}
                    @endif
                </nav>
            </div>
        </div>
    </div>
</div>
