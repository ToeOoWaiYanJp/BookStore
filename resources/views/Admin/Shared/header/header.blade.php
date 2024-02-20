<div class="bg-dark text-light d-flex justify-content-between align-items-center px-3 px-md-5 py-2">
    <div class="d-flex align-items-center">
        <img src="{{asset('img/bg_test.jpg') }}" class="rounded" style="width: 100px;" alt="">
        <a class="text-light" data-bs-toggle="offcanvas" href="#adminTabsCanvas" role="button" aria-controls="adminTabsCanvas">
        <i class="fa-solid fa-bars fa-2x ms-2 ms-md-3"></i>
        </a>
    </div>
    <div>
        <span class="bg-dark border-0 text-secondary fw-bold" data-bs-toggle="dropdown"><i class="fa-solid fa-user me-1 fs-5"></i>{{ auth('admin')->user()->username }}</span>
    </div>
</div>