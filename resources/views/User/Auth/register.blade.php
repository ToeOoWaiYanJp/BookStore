@extends('User.Layout.master')

@section('title', 'Register Page')

@section('script')
    <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
@endsection

@section('content')
    <div class="container-fluid-lg p-0 bg-secondary-subtle">
        <div class="position-relative">
            <div class="container-fluid px-0">
                <div class="row align-items-stretch m-auto flex-column flex-row-reverse">
                    <div class="col-lg-8 px-5">
                        <div class="p-5 mx-lg-5 position-relative">
                            <div class="mx-auto d-flex justify-center flex-column align-items-center">
                                <h2 class="display-6 pb-3">Create your account</h2>
                                <p class="text-secondary h6 bs_fw-300 pb-3">Add your account here, it's
                                    free..</p>
                                <form class="py-3 pt-lg-5 w-100 md-mx-w-550 mx-auto" action="{{ route('user.create') }}"
                                    method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="username" class="form-label text-secondary fw-normal">Username</label>
                                        <input name="username" type="text" class="form-control" id="username"
                                            aria-describedby="infotext" required>
                                    </div>
                                    @error('username')
                                        <p>{{ $message }}</p>
                                    @enderror
                                    <div class="mb-3">
                                        <label for="firstname" class="form-label text-secondary fw-normal">First
                                            Name</label>
                                        <input name="first_name" type="text" class="form-control" id="firstname"
                                            aria-describedby="infotext" required>
                                    </div>
                                    @error('first_name')
                                        <p>{{ $message }}</p>
                                    @enderror
                                    <div class="mb-3">
                                        <label for="lastname" class="form-label text-secondary">Last Name</label>
                                        <input name="last_name" type="text" class="form-control" id="lastname">
                                    </div>
                                    @error('last_name')
                                        <p>{{ $message }}</p>
                                    @enderror
                                    <div class="mb-3">
                                        <label for="Email" class="form-label text-secondary">Email address</label>
                                        <input name="email" type="email" class="form-control" id="Email">
                                    </div>
                                    @error('email')
                                        <p>{{ $message }}</p>
                                    @enderror
                                    <div class="mb-3">
                                        <label for="Password" class="form-label text-secondary">Password</label>
                                        <input name="password" type="password" class="form-control" id="Password">
                                    </div>
                                    @error('password')
                                        <p>{{ $message }}</p>
                                    @enderror
                                    <div class="mb-3">
                                        <label for="confirmPassword" class="form-label text-secondary">Confirm
                                            Password</label>
                                        <input name="password_confirmation" type="password" class="form-control"
                                            id="confirmPassword">
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input name="terms" type="checkbox" class="form-check-input" id="Checkbox">
                                        <label class="form-check-label" for="Checkbox">I accept Terms and Conditions</label>
                                    </div>
                                    @error('terms')
                                        <p>{{ $message }}</p>
                                    @enderror
                                    <button type="submit" class="btn btn-secondary w-100">Create Account</button>

                                    <p class="text-secondary pt-3 small">Already have an account?
                                        <a href="{{ route('user.login') }}" class="text-decoration-none">Sign In</a>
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
                                        <img src="../img/sign.jpg" class="d-block w-100 h-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block text-start">
                                            <div class="h2">
                                                <i class="fa-solid fa-quote-left"></i>
                                            </div>
                                            <p class="testimonial">Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                                                Corrupti atque et dolore. Voluptate, fugit.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item h-100 form-carousel">
                                        <img src="https://s3.amazonaws.com/assets.mockflow.com/app/wireframepro/blockui/M261ec5fd9139384cf97b40f2c8293cf61643376699423/assets/Mda441a1baa603356b06e27edc5e149e71643376756715/signup-layout4-img2.jpg"
                                            class="d-block w-100 h-100" alt="...">
                                        <div class="carousel-caption d-none d-md-block text-start">
                                            <div class="h2">
                                                <i class="fa-solid fa-quote-left"></i>
                                            </div>
                                            <p class="testimonial">Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                                                Corrupti atque et dolore. Voluptate, fugit.</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item h-100 form-carousel">
                                        <img src="https://s3.amazonaws.com/assets.mockflow.com/app/wireframepro/blockui/M261ec5fd9139384cf97b40f2c8293cf61643376699423/assets/Mede7f105ddd2cce7d84f18f47c17940f1643376755261/signup-layout4-img3.jpg"
                                            class="d-block w-100 h-100" alt="...">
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
