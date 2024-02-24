@extends('User.Layout.master')

@section('content')
    <div class="container-fluid-lg p-0 bg-secondary-subtle">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3 bg-white px-3 pt-4 pb-5 d-none d-md-block">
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
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Adventure</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Comics</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Horror</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Programming</a>
                    </div>
                    <div class="d-flex flex-column gap-2 mb-4">
                        <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Author<i
                                class="fa-solid fa-person ms-2"></i></h6>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">James Gunn</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Bruno Mars</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Randy Orton</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">John Doe</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">Matt Murdock</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">MoistCritikal</a>
                    </div>
                    <div class="d-flex flex-column gap-2 mb-4">
                        <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Filter by Price:<i
                                class="fa-solid fa-tag ms-2"></i></h6>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">10-20</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">21-30</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">31-40</a>
                        <a href="#" class="filter-links text-decoration-none text-secondary fw-bold">41-50</a>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <h6 class="fw-bold border-bottom border-dark-subtle m-0 pb-2">Filter by Rating: <i
                                class="fa-solid fa-star"></i></h6>
                        <a href="#" class="text-decoration-none text-dark">
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                        </a>
                        <a href="#" class="text-decoration-none text-dark">
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star opacity-75"></i>
                        </a>
                        <a href="#" class="text-decoration-none text-dark">
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star opacity-75"></i>
                            <i class="fa-solid fa-star opacity-75"></i>
                        </a>
                        <a href="#" class="text-decoration-none text-dark">
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star" style="color: #ffd500;"></i>
                            <i class="fa-solid fa-star opacity-75"></i>
                            <i class="fa-solid fa-star opacity-75"></i>
                            <i class="fa-solid fa-star opacity-75"></i>
                        </a>
                        <a href="#" class="text-decoration-none text-dark">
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
                        <div class="modal fade" id="success" tabindex="-1" aria-labelledby="successModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content text-center">
                                    <div class="modal-body pb-1 pt-3 fw-bold">
                                        <h1 id="successModalLabel"><i
                                                class="fa-solid fa-check border border-3 border-dark bg-warning rounded-circle p-3"></i>
                                        </h1>
                                        <p class="mt-4">Added to whilist!</p>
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
                                <div
                                    class="text-center d-flex flex-column justify-content-center align-items-center w-100">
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
                    <div class="d-flex justify-content-center justify-content-md-start mb-4 border gap-3 flex-wrap">
                        @foreach($books as $book)
                            @include('User.Shared.books.shop-book')
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        {{$books->links()}}
                        {{-- <nav aria-label="Page navigation">
                            <ul class="pagination shadow-sm">
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <li class="page-item"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                           
                        </nav> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
