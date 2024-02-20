@extends('User.Layout.master')

@section('title','Home Page')

@section('content')
        <!-- hero section start  -->
        <div class="container-fluid p-0 position-relative bg-dark overflow-hidden">
            <div class="container-fluid position-absolute z-1 top-0 bottom-0 start-0 end-0 bg-dark bg-opacity-50">
                <div class="row align-items-center h-100">
                    <div class="col-12 d-flex flex-column align-items-center justify-content-center h-100 text-light px-5 text-center">
                        <h5>Read Books, Be Smart</h5>
                        <p class="text-secondary hero-text mt-1">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Consectetur ad neque fuga nemo molestiae repellat, consequatur sed, aliquid eos recusandae quae aperiam ea necessitatibus sunt consequuntur provident libero nisi vero?
                        </p>
                        <a href="../Pages/login.php" class="btn btn-outline-warning mt-1 mt-lg-3 hero-text">Shop Now</a>
                    </div>
                </div>
            </div>

            <div id="heroSectionBanner" class="carousel slide carousel-fade z-0 opacity-25" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active position-relative" data-bs-interval="2500">
                        <img src="./img/book2.jpg" class="d-block w-100 hero-slide-img" alt="...">
                    </div>
                    <div class="carousel-item" data-bs-interval="2500">
                        <img src="./img/bg_test.jpg" class="d-block w-100 hero-slide-img" alt="...">
                    </div>
                    <div class="carousel-item" data-bs-interval="3000">
                        <img src="./img/book1.jpg" class="d-block w-100 hero-slide-img" alt="...">
                    </div>
                </div>
            </div>

        </div>
        <!-- hero section end  -->

        <!-- Modal Pop-up start -->
        <!-- Add to Cart Success Modal -->
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-center">
                    <div class="modal-body pb-1 pt-3 fw-bold">
                        <h1 id="successModalLabel"><i class="fa-solid fa-check border border-3 border-dark bg-warning rounded-circle p-3"></i></h1>
                        <p class="mt-4">Product has been added to cart.</p>
                    </div>
                    <div class="modal-footer mx-auto">
                        <button type="button" class="btn btn-warning border border-dark border-2 px-4 py-1 fw-bold opacity-75" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add to Cart Failed Modal -->
        <div class="modal fade" id="failedModal" tabindex="-1" aria-labelledby="failedModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-center">
                    <div class="modal-body pb-1 pt-3 fw-bold">
                        <h1 id="failedModalLabel"><i class="fa-solid fa-xmark border border-3 border-dark bg-warning rounded-circle py-3 px-4"></i></h1>
                        <p class="mt-4">Product is already in the Cart!</p>
                    </div>
                    <div class="modal-footer mx-auto">
                        <button type="button" class="btn btn-warning border border-dark border-2 px-4 py-1 fw-bold opacity-75" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Pop-up end -->

        <!-- categories section start -->
        <div class="pt-5">
            <div class="container px-4">
                <h2 class="pb-1 pb-md-2 w-100 text-center">
                    Popular Categories
                </h2>
                <p class="text-center text-muted">
                    What type of book are you looking for? We have it all.
                </p>
            </div>

            <div class="container-fluid px-4 py-3 pb-5 my-3">
                <div class="row align-items-center flex-wrap pb-3">
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #0033bb;border-bottom: 2px solid #0033bb">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-laptop-code fs-1 category-logo text-primary"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">IT</h4>
                        </a>
                        </div>
                    </div>

                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #00b315;border-bottom: 2px solid #00b315">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-network-wired fs-1 category-logo" style="color: #00b315;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Network</h4>
                        </a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #004dd1;border-bottom: 2px solid #004dd1">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-wand-sparkles fs-1 category-logo" style="color: #004dd1;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Fantasy</h4>
                        </a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #e00078;border-bottom: 2px solid #e00078">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-brain fs-1 category-logo" style="color: #e00078;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Science</h4>
                        </a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #4a17af;border-bottom: 2px solid #4a17af">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-mask fs-1 category-logo" style="color: #4a17af;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Comics</h4>
                        </a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #da0000;border-bottom: 2px solid #da0000">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-handcuffs fs-1 category-logo" style="color: #da0000;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Crime</h4>
                        </a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #c600e0;border-bottom: 2px solid #c600e0">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-heart fs-1 category-logo" style="color: #c600e0;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Romance</h4>
                        </a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-4 col-xl-3 px-2 px-lg-3 px-xl-5 py-0 py-md-3 my-2">
                        <div class="text-center shadow bg-white rounded-pill" style="border-top: 2px solid #333333;border-bottom: 2px solid #333333">
                        <a href="itsWorking" class="d-block px-3 py-2 py-md-4 rounded-pill text-decoration-none text-dark">
                            <i class="fa-solid fa-ghost fs-1 category-logo" style="color: #333333;"></i>
                            <h4 class="fw-bold opacity-75 mt-0 mt-md-2 category-text">Horror</h4>
                        </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- categories section end -->

        <!-- best sellers section start -->
        <div class="container-lg p-0 mb-5">
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold m-0">Best Sellers</h4>
                <a href="#" class="btn btn-warning fw-bold opacity-75 shadow-sm rounded-0">View all (9)</a>
            </div>
            <div class="row row-gap-2 mx-0 mx-md-5">
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn" data-bs-toggle="modal" data-bs-target="#successModal"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book2.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn" data-bs-toggle="modal" data-bs-target="#failedModal"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Linux for Beginners</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book3.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Computer Security Fundamentals</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- best sellers section end -->
        
        <!-- promotion section start -->
        <div class="container-lg p-0">
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold m-0">Promotion Deals</h4>
                <a href="#" class="btn btn-warning fw-bold opacity-75 shadow-sm rounded-0">View all (12)</a>
            </div>
            <div class="row row-gap-3 mx-0 mx-md-5">
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold"><del class="text-black-50 me-2">$330.45</del>$245.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold"><del class="text-black-50 me-2">$330.45</del>$245.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold"><del class="text-black-50 me-2">$330.45</del>$245.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold"><del class="text-black-50 me-2">$330.45</del>$245.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold"><del class="text-black-50 me-2">$330.45</del>$245.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold"><del class="text-black-50 me-2">$330.45</del>$245.45</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- promotion section end -->

        <!-- banner section start -->
        <div class="my-5">
            <div id="promotionBanner" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators mb-0">
                    <button type="button" data-bs-target="#promotionBanner" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#promotionBanner" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#promotionBanner" data-bs-slide-to="2" aria-label="Slide 3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active position-relative" data-bs-interval="10000">
                        <a href="#">
                            <img src="./img/banner2.jpg" class="d-block w-100 banner-slide-img" alt="...">
                        </a>
                    </div>
                    <div class="carousel-item" data-bs-interval="2000">
                        <a href="#">
                            <img src="./img/banner3.jpg" class="d-block w-100 banner-slide-img" alt="...">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="#">
                            <img src="./img/banner1.jpg" class="d-block w-100 banner-slide-img" alt="...">
                        </a>
                    </div>
                </div>
                <button class="carousel-control-prev d-none d-md-inline-block" type="button" data-bs-target="#promotionBanner" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next d-none d-md-inline-block" type="button" data-bs-target="#promotionBanner" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- banner section end -->
        
        <!-- coming soon section start -->
        <div class="container-lg p-0 mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold m-0">Books Coming Soon</h4>
                <a href="#" class="btn btn-warning fw-bold opacity-75 shadow-sm rounded-0">View all (13)</a>
            </div>
            <div class="row row-gap-2 mx-0 mx-md-5">
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book2.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Linux for Beginners</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book3.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Computer Security Fundamentals</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-top bg-white w-100 border-secondary-subtle position-absolute">
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2 border-top">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- coming soon section end -->

        <!-- New Books section start -->
        <div class="container-lg p-0 mb-5">
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h4 class="fw-bold m-0">New Books</h4>
                <a href="#" class="btn btn-warning fw-bold opacity-75 shadow-sm rounded-0">View all (10)</a>
            </div>
            <div class="row row-gap-2 mx-0 mx-md-5">
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-bottom bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book2.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-bottom bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2">
                            <h6 class="fw-bold">Linux for Beginners</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book3.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-bottom bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2">
                            <h6 class="fw-bold">Computer Security Fundamentals</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-bottom bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-bottom bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 px-1 px-md-2">
                    <div class="text-center border border-2 bg-white home-section-books h-100">
                        <div class="position-relative overflow-hidden">
                            <img src="./img/book1.jpg" class="img-fluid" alt="">
                            <div class="d-flex home-section-books-btn-group gap-2 justify-content-around pt-2 border-bottom bg-white w-100 border-secondary-subtle position-absolute">
                                <button class="btn book-btn"><i class="fa-solid fa-cart-shopping fs-5"></i></button>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-eye fs-5"></i></a>
                                <a href="book_details.php" class="btn book-btn"><i class="fa-solid fa-bookmark fs-5"></i></a>
                            </div>
                        </div>
                        <div class="p-2">
                            <h6 class="fw-bold">Hands on Microsoft Windows Server 2016</h6>
                            <small class="text-success fw-bold">$330.45</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- recently reviewed section end -->

        <!-- start of Features single horizontal block with three blocks -->

        <!-- <div class="container pb-4">
            <div class="row align-items-center shadow">
                <div class="col col-sm-12 col-md-6 p-3">
                    <img src="https://s3.amazonaws.com/assets.mockflow.com/app/wireframepro/blockui/M0979ebf0821e39258b28fb62df1f76f91645677288480/assets/M73e9b7dbcaad307eb6d39991870426651645682533020/12.svg" alt="" />
                </div>
                <div class="col col-sm-12 col-md-6 p-3">
                    <div class="">
                        <h1 class="fs-3 fw-bolder">
                            Ready made app components for quick designing
                        </h1>
                        <p class="fs-5 fw-normal">
                            Designing with various categories of app, with multiple
                            components , by importing from store.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row py-4 h-100 gap-3 gap-md-0">
                <div class="col-md-4">
                    <div class="card p-2 bg-white shadow">
                        <img src="https://s3.amazonaws.com/assets.mockflow.com/app/wireframepro/blockui/M0979ebf0821e39258b28fb62df1f76f91645677288480/assets/M20673966833bf8c05118bf16a38b849c1645782775352/18.svg" alt="" class="card-img-top features-img" />
                        <div class="card-body my-3">
                            <h5 class="card-title fw-bold">Ready made packs</h5>
                            <p class="card-text">
                                Having n number of ready made components, to have quick drag and
                                drop facilities.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-2 bg-white shadow">
                        <img src="https://s3.amazonaws.com/assets.mockflow.com/app/wireframepro/blockui/M0979ebf0821e39258b28fb62df1f76f91645677288480/assets/M9b6d63bdeec9a887999558d140cbbb291645678448623/1.svg" alt="" class="card-img-top features-img" />
                        <div class="card-body my-3">
                            <h5 class="card-title fw-bold">Store Items</h5>
                            <p class="card-text">
                                Download quickly the templates shared by pulic users and to
                                boost speed.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-2 bg-white shadow">
                        <img src="https://s3.amazonaws.com/assets.mockflow.com/app/wireframepro/blockui/M0979ebf0821e39258b28fb62df1f76f91645677288480/assets/M6df824ec6823f4e21531943890eb1e851645782640900/17.svg" alt="" class="card-img-top features-img" />
                        <div class="card-body my-3">
                            <h5 class="card-title fw-bold">Quick Tools</h5>
                            <p class="card-text">
                                The tooling lists, which have the multiple categories, to faster
                                usage.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- end of Features single horizontal block with three blocks -->

        <!-- <div class="container-lg mt-3 mb-5 d-flex flex-column gap-5">
            <h3 class="text-center text-decoration-underline">Our Authors</h3>
            <div class="row align-items-center border-bottom border-dark-subtle">
                <div class="col-md-4 p-0">
                    <img src="./img/bg_test.jpg" class="w-100 h-100 object-fit-cover" alt="">
                </div>
                <div class="col-md-8 px-5 py-3">
                    <p class="fs-4 fw-bold">Aung Zay</p>
                    <small>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                        Vero id minima minus repellendus qui fugit eius odio, aperiam accusantium?
                         Accusamus eligendi impedit maiores pariatur officia nisi id voluptates
                          eaque atque!
                    </small>
                </div>
            </div>
            <div class="row align-items-center border-bottom border-dark-subtle">
                <div class="col-md-4 p-0">
                    <img src="./img/bg_test.jpg" class="w-100 h-100 object-fit-cover" alt="">
                </div>
                <div class="col-md-8 px-5 py-3">
                    <p class="fs-4 fw-bold">Aung Zay</p>
                    <small>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                        Vero id minima minus repellendus qui fugit eius odio, aperiam accusantium?
                         Accusamus eligendi impedit maiores pariatur officia nisi id voluptates
                          eaque atque!
                    </small>
                </div>
            </div>
            <div class="row align-items-center border-bottom border-dark-subtle">
                <div class="col-md-4 p-0">
                    <img src="./img/bg_test.jpg" class="w-100 h-100 object-fit-cover" alt="">
                </div>
                <div class="col-md-8 px-5 py-3">
                    <p class="fs-4 fw-bold">Aung Zay</p>
                    <small>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                        Vero id minima minus repellendus qui fugit eius odio, aperiam accusantium?
                         Accusamus eligendi impedit maiores pariatur officia nisi id voluptates
                          eaque atque!
                    </small>
                </div>
            </div>
        </div> -->
        
        <!-- start of FAQ section -->
        
        <div class="container mt-5 border-top border-secondary-subtle">
            <div class="row py-5 gap-5 gap-md-0">
                <div class="col-md-5 pe-5">
                    <h2 class="pb-2 fw-bold">
                        FAQ's
                    </h2>
                    <small>
                        Pick the 'Our' plan if it is only about brainstorming UI ideas.
                        But if you want to manage your entire product design workflow
                        without restrictions, then choose the ProductDesign plan.
                    </small>
                </div>
                <div class="col-md-7 ps-4">
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <p class="w-100">
                                <small class="w-100 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapseExample">
                                    Which plan should I choose?
                                </small>
                            </p>
                            <div class="collapse" id="collapse1">
                                <small class="text-secondary">
                                    Pick the 'Our' plan if it is only about brainstorming UI ideas.
                                    But if you want to manage your entire product design workflow
                                    without restrictions, then choose the ProductDesign plan. 
                                </small>
                            </div>
                        </div>
                        <div>
                            <p class="w-100">
                                <small class="w-100 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapseExample">
                                    Where can I download the books I've bought?
                                </small>
                            </p>
                            <div class="collapse" id="collapse2">
                                <small class="text-secondary">
                                    There is a "My Books" Page where you can find and download all the books you have bought.
                                </small>
                            </div>
                        </div>
                        <div>
                            <p class="w-100">
                                <small class="w-100 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapseExample">
                                    Is the payment gateway secure?
                                </small>
                            </p>
                            <div class="collapse" id="collapse3">
                                <small class="text-secondary">
                                    Yes, we use the safest and most secure web sockets to make sure that transactions are safely performed.
                                </small>
                            </div>
                        </div>
                        <div>
                            <p class="w-100">
                                <small class="w-100 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseExample">
                                    Can I change my profile details?
                                </small>
                            </p>
                            <div class="collapse" id="collapse4">
                                <small class="text-secondary">
                                    You may change account details such as your profile picture and your username in your profile page by clicking on "Edit Profile".
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of FAQ section -->
@endsection
