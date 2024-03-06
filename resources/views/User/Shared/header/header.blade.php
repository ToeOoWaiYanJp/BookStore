<nav class="fw-bold navbar navbar-light bg-warning px-2 px-md-5 py-2 py-md-3 navbar-expand-lg shadow-sm">
    <a href="#top"
        class="top-btn d-flex justify-content-center align-items-center text-decoration-none rounded-circle shadow-sm position-fixed end-0 bottom-0 me-4 mb-5"><i
            class="fs-5 fa-solid fa-angles-up"></i></a>
    <div class="container-fluid">
        <a class="navbar-brand me-5" href="{{ route('user.index') }}"><img src="{{ asset('img/book.png') }}" width="50px"
                height="50px"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02"
            aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul class="navbar-nav my-2 my-lg-0 gap-0 gap-md-2 text-center me-auto">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{ route('user.index') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.book.index') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.author.index') }}">Our Authors</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.giftcard.index') }}">Gift Cards</a>
                </li>
                <li class="nav-item me-lg-3">
                    <a class="nav-link" href="{{ route('user.aboutus.index') }}">About Us</a>
                </li>
            </ul>
            <ul class="navbar-nav mx-md-5 my-2 my-lg-0 gap-md-3 text-center">
                <li class="nav-item">
                    <form action="" class="d-flex me-2 shadow-sm mb-4 mb-md-0">
                        <input type="search" class="form-control rounded-end-0" placeholder="Author, Book Name"
                            name="" id="">
                        <button class="bg-dark-subtle px-2 border-0 rounded-end-1 fs-5" type="submit"><i
                                class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.wishlist.index') }}" data-bs-toggle="tooltip"
                        data-bs-placement="bottom" data-bs-title="My Wishlist"><i
                            class="fa-regular fa-bookmark fs-4"></i></a>
                </li>
                <li class="nav-item">
                    @auth
                        <a class="nav-link" href="{{ route('user.profile.show', auth()->id()) }}" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-title="My Account"><i
                                class="fa-regular fa-user fs-4"></i></a>
                    @endauth
                    @guest
                        <a class="nav-link" href="{{ route('user.login') }}" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-title="Login"><i
                                class="fa-solid fa-right-to-bracket fs-4"></i></a>
                    @endguest
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('user.cart.index')}}" data-bs-toggle="tooltip" data-bs-placement="bottom"
                        data-bs-title="My Cart">
                        <i class="fa-solid fa-cart-shopping fs-4 position-relative">
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 11px;">
                                3
                                <span class="visually-hidden">unread messages</span>
                            </span>
                        </i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
