@extends('User.Layout.master')

@section('title', 'Login Page')

@section('script')
    <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
@endsection

@section('content')
    <div class="container-fluid-lg p-0 bg-secondary-subtle">
        <div class="position-relative">
            <div class="container-fluid px-0">
                <div class="row align-items-stretch m-auto flex-column flex-row-reverse">
                    <div class="col-lg-8 px-5">
                        <div class="p-5 mx-lg-5 position-relative">
                            <div class="mx-auto d-flex justify-center flex-column align-items-center">
                                <h2 class="display-6 pb-3">Sign into your account</h2>
                                <form class="py-3 pt-lg-5 w-100 md-mx-w-550 mx-auto" action="{{ route('user.authenticate') }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="Email" class="form-label text-secondary">Email address</label>
                                        <input name="email" type="email" class="form-control" id="Email">
                                    </div>
                                    <div class="mb-4">
                                        <label for="Password" class="form-label text-secondary">Password</label>
                                        <input name="password" type="password" class="form-control" id="Password">
                                    </div>
                                    <div class="mb-4 form-check">
                                        <input name="remember" type="checkbox" class="form-check-input" id="Checkbox">
                                        <label class="form-check-label" for="Checkbox">Remember Me</label>
                                    </div>
                                    <button type="submit" class="btn btn-secondary w-100">Submit</button>
                                    <p class="text-secondary pt-3 small">Don't have an account yet?
                                        <a href="{{ route('user.register') }}" class="text-decoration-none">Register</a>
                                    </p>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 px-0 d-none d-lg-block">
                        <div class="d-none d-lg-block h-100">
                            <div id="create_account_carousel" class="carousel slide autoplay carousel-fade h-100"
                                data-bs-ride="carousel">
                                <div class="carousel-inner h-100">
                                    <div class="carousel-item h-100 active form-carousel">
                                        <img src="../img/login_cover1.jpg" class="w-100 h-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block text-start">
                                            <div class="h2">
                                                <i class="fa-solid fa-quote-left"></i>
                                            </div>
                                            <p class="testimonial">Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                                                Corrupti atque et dolore. Voluptate, fugit.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item h-100 form-carousel">
                                        <img src="../img/login_cover1.jpg" class="w-100 h-400" alt="...">
                                        <div class="carousel-caption d-none d-md-block text-start">
                                            <div class="h2">
                                                <i class="fa-solid fa-quote-left"></i>
                                            </div>
                                            <p class="testimonial">Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                                                Corrupti atque et dolore. Voluptate, fugit.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item h-100 form-carousel">
                                        <img src="../img/login_cover.jpg" class="d-block w-100 h-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block text-start">
                                            <div class="h2">
                                                <i class="fa-solid fa-quote-left"></i>
                                            </div>
                                            <p class="testimonial">Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                                                Corrupti atque et dolore. Voluptate, fugit.</p>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#create_account_carousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#create_account_carousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
