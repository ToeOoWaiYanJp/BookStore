@extends('User.Layout.master')

@section('title', 'About Us')

@section('content')
    <div class="min-vh-100 container-fluid-lg p-0">

        <!-- hero section start -->
        <div class="min-vh-100 bg-success opacity-75 d-flex flex-column justify-content-center align-items-center px-5 mb-4">
            <h1 class="fw-bold text-light">All About Us</h1>
            <h6 class="text-center px-1 px-md-5 mt-3 fs-5 text-black">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure modi animi alias explicabo. Accusamus
                consequuntur officiis officia minus reiciendis consectetur. Lorem ipsum dolor sit amet consectetur
                adipisicing elit. Animi, amet.
            </h6>
            <a href="#" class="btn btn-warning fw-bold text-dark rounded-pill px-4 fs-5 my-5">Explore Our Features</a>
            <h6 class="text-center px-5 text-black">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic, nihil!
            </h6>
        </div>
        <!-- hero section end -->

        <div class="container-fluid px-5 py-3">
            <h3 class="text-center fw-bold mb-4">Our Features</h3>
            <div class="row row-gap-3">
                <div class="feature-box col-md-6 col-lg-3">
                    <div
                        class="d-flex shadow-sm h-100 flex-column border-top border-2 p-3 border-warning align-items-center bg-white rounded">
                        <i class="fa-solid fa-truck fs-4 bg-warning p-3 rounded-circle mb-2"></i>
                        <h5 class="fw-bold text-muted mt-2 mb-3">Cash On Delivery</h5>
                        <small class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit culpa error
                            molestiae similique commodi accusamus, necessitatibus aliquid dolor nulla? Dolores voluptate est
                            beatae dignissimos. Pariatur officiis dolorem amet in dicta!</small>
                    </div>
                </div>
                <div class="feature-box col-md-6 col-lg-3">
                    <div
                        class="d-flex shadow-sm h-100 flex-column border-top border-2 p-3 border-info align-items-center bg-white rounded">
                        <i class="fa-solid fa-truck fs-4 bg-info p-3 rounded-circle mb-2"></i>
                        <h5 class="fw-bold text-muted mt-2 mb-3">Guranteed Arrival</h5>
                        <small class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Harum ducimus
                            fugiat aliquam magnam asperiores. Officiis suscipit laborum fuga ea molestias.!</small>
                    </div>
                </div>
                <div class="feature-box col-md-6 col-lg-3">
                    <div
                        class="d-flex shadow-sm h-100 flex-column border-top border-2 p-3 border-danger align-items-center bg-white rounded">
                        <i class="fa-solid fa-truck fs-4 bg-danger p-3 rounded-circle mb-2"></i>
                        <h5 class="fw-bold text-muted mt-2 mb-3">24/7 Customer Service</h5>
                        <small class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit culpa error
                            molestiae similique commodi accusamus, necessitatibus aliquid dolor nulla? Dolores voluptate est
                            beatae dignissimos. Pariatur officiis dolorem amet in dicta!</small>
                    </div>
                </div>
                <div class="feature-box col-md-6 col-lg-3">
                    <div
                        class="d-flex shadow-sm h-100 flex-column border-top border-2 p-3 border-success align-items-center bg-white rounded">
                        <i class="fa-solid fa-truck fs-4 bg-success p-3 rounded-circle mb-2"></i>
                        <h5 class="fw-bold text-muted mt-2 mb-3">Special Events</h5>
                        <small class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit culpa error
                            molestiae similique commodi accusamus, necessitatibus aliquid dolor nulla? Dolores voluptate est
                            beatae dignissimos. Pariatur officiis dolorem amet in dicta!</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Authors section start -->
        <div class="container-fluid mt-5">
            <h3 class="text-center fw-bold">Meet Our Team</h3>
            <div class="row px-4 py-3 gap-3 gap-md-0">
                <div class="col-md-4 px-0 px-md-3">
                    <div class="border border-dark-subtle">
                        <img src="../img/bg_test.jpg" class="w-100">
                        <div class="p-3 d-flex flex-column gap-2">
                            <h5 class="text-center">Daniel Redcliffe</h5>
                            <small class="text-muted">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Cumque
                                architecto quasi debitis tempore explicabo a enim itaque error laboriosam quis?</small>
                            <small><span class="fw-bold me-1">Popular Books: </span>Harry Potter, Game of Thrones</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-0 px-md-3">
                    <div class="border border-dark-subtle">
                        <img src="../img/bg_test.jpg" class="w-100" alt="">
                        <div class="p-3 d-flex flex-column gap-2">
                            <h5 class="text-center">Daniel Redcliffe</h5>
                            <small class="text-muted">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Cumque
                                architecto quasi debitis tempore explicabo a enim itaque error laboriosam quis?</small>
                            <small><span class="fw-bold me-1">Popular Books: </span>Harry Potter, Game of Thrones</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 px-0 px-md-3">
                    <div class="border border-dark-subtle">
                        <img src="../img/bg_test.jpg" class="w-100" alt="">
                        <div class="p-3 d-flex flex-column gap-2">
                            <h5 class="text-center">Daniel Redcliffe</h5>
                            <small class="text-muted">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Cumque
                                architecto quasi debitis tempore explicabo a enim itaque error laboriosam quis?</small>
                            <small><span class="fw-bold me-1">Popular Books: </span>Harry Potter, Game of Thrones</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Authors section end -->

        <!-- Events section start -->
        <div class="container-fluid px-4 mb-5">
            <h2 class="text-center fw-bold pt-3 pt-md-5 pb-2 pb-md-0">Our Events</h2>
            <div class="d-flex flex-column p-2 p-md-4">
                <div class="row bg-white rounded-2 shadow align-items-center p-0 p-md-3">
                    <div class="col-md-5 p-0 p-md-2">
                        <img src="../img/group.jpg" class="w-100 rounded" alt="">
                    </div>
                    <div class="col-md-6 p-3">
                        <h4 class="fw-bold mb-3 text-center text-md-start">
                            Event Title
                        </h4>
                        <small class="text-secondary">
                            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ducimus, aliquid, reprehenderit nisi
                            sed maxime suscipit quidem nemo mollitia accusamus dolorum necessitatibus quo tempore facilis,
                            in laudantium temporibus eum dolor assumenda obcaecati et. Id, maiores corrupti.
                        </small>
                        <p class="mt-4 text-end text-md-start">21-2-2023</p>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-column p-2 p-md-4">
                <div class="row bg-white rounded-2 shadow align-items-center p-0 p-md-3">
                    <div class="col-md-5 p-0 p-md-2">
                        <img src="../img/booksell.jpg" class="w-100 rounded" alt="">
                    </div>
                    <div class="col-md-6 p-3">
                        <h4 class="fw-bold mb-3 text-center text-md-start">
                            Event Title
                        </h4>
                        <small class="text-secondary">
                            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ducimus, aliquid, reprehenderit nisi
                            sed maxime suscipit quidem nemo mollitia accusamus dolorum necessitatibus quo tempore facilis,
                            in laudantium temporibus eum dolor assumenda obcaecati et. Id, maiores corrupti.
                        </small>
                        <p class="mt-4 text-end text-md-start">21-2-2023</p>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-column p-2 p-md-4">
                <div class="row bg-white rounded-2 shadow align-items-center p-0 p-md-3">
                    <div class="col-md-5 p-0 p-md-2">
                        <img src="../img/library.jpg" class="w-100 rounded" alt="">
                    </div>
                    <div class="col-md-6 p-3">
                        <h4 class="fw-bold mb-3 text-center text-md-start">
                            Event Title
                        </h4>
                        <small class="text-secondary">
                            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ducimus, aliquid, reprehenderit nisi
                            sed maxime suscipit quidem nemo mollitia accusamus dolorum necessitatibus quo tempore facilis,
                            in laudantium temporibus eum dolor assumenda obcaecati et. Id, maiores corrupti.
                        </small>
                        <p class="mt-4 text-end text-md-start">21-2-2023</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Events section end -->

        <div class="container-fluid px-4">
            <!-- Delivery terms section start -->
            <div class="bg-white p-4 rounded-2 shadow my-5">
                <h3 class="fw-bold mb-4">Delivery Terms:</h3>
                <h5 class="fw-bold">Delivery Options</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur praesentium tenetur necessitatibus
                    optio quisquam eaque quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis
                    sunt dolorum corporis voluptas neque?
                </p>
                <h5 class="fw-bold">Estimated Delivery time</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur praesentium tenetur necessitatibus
                    optio quisquam eaque quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis
                    sunt dolorum corporis voluptas neque?
                </p>
                <h5 class="fw-bold">Order processing time</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur praesentium tenetur necessitatibus
                    optio quisquam eaque quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis
                    sunt dolorum corporis voluptas neque?
                </p>
                <h5 class="fw-bold">Shipment Tracking</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur praesentium tenetur necessitatibus
                    optio quisquam eaque quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis
                    sunt dolorum corporis voluptas neque?
                </p>
            </div>
            <!-- Delivery terms section end -->

            <!-- Return policy section start -->
            <div class="bg-white p-4 rounded-2 shadow my-5">
                <h3 class="fw-bold mb-4">Our return policy:</h3>
                <h5 class="fw-bold">Eligibility for returns</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur praesentium tenetur necessitatibus
                    optio quisquam eaque quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis
                    sunt dolorum corporis voluptas neque?
                </p>
                <h5 class="fw-bold">Return process:</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur praesentium tenetur necessitatibus
                    optio quisquam eaque quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis
                    sunt dolorum corporis voluptas neque?
                </p>
                <h5 class="fw-bold">Return shipping</h5>
                <p class="text-muted">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. tenetur necessitatibus optio quisquam eaque
                    quia blanditiis iusto, deleniti dolorum, molestiae, placeat veritatis! Ratione quis sunt dolorum
                    corporis voluptas neque?
                </p>
            </div>
            <!-- Return policy section end -->

            <!-- map start -->
            <div class="row m-0 m-md-5">
                <div class="col-md-6">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d777232.8531695551!2d-75.19169120604022!3d40.451679870103845!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c3d43e3b575e25%3A0x897a8b74837be5c9!2sBarnes%20%26%20Noble!5e0!3m2!1sen!2smm!4v1709396336862!5m2!1sen!2smm"
                        style="width: 100%;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold fs-4 mb-3">Our Store Location</h5>
                    <p class="text-secondary">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus, aut? Obcaecati quibusdam delectus
                        suscipit eveniet in laboriosam mollitia recusandae tempore commodi, corrupti ab at fugit quam
                        voluptatum consequatur laborum rem sunt veniam? Dolore, suscipit! Sint qui ipsam reprehenderit
                        commodi consequatur, aliquam voluptatibus. Aliquam perspiciatis dolores minus, quo architecto
                        asperiores sapiente.
                    </p>
                </div>
            </div>
            <!-- map end -->
        </div>
    </div>
@endsection
