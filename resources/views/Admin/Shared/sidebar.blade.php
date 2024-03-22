<div class="offcanvas offcanvas-start" tabindex="-1" id="adminTabsCanvas" aria-labelledby="adminTabsCanvasLabel">
    <div class="offcanvas-header bg-dark justify-content-end">
        <button type="button" class="btn text-white-50" data-bs-dismiss="offcanvas" aria-label="Close"><i
                class="fa-solid fa-xmark fa-2x"></i></button>
    </div>
    <div class="offcanvas-body bg-dark p-0">
        <div>
            <a href="{{ route('admin.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                Dashboard
            </a>
        </div>
        <div class="accordion accordion-flush" id="accordionAccountFlush">
            <div class="accordion-item">
                <button type="button" class="w-100 bg-dark text-secondary border-0 p-3" data-bs-toggle="collapse"
                    data-bs-target="#flushAccountCollapse" aria-expanded="false" aria-controls="flushAccountCollapse">
                    Accounts <i class="fa fa-angle-down"></i>
                </button>
                <div id="flushAccountCollapse" class="accordion-collapse collapse bg-dark rounded-0"
                    data-bs-parent="#accordionAccountFlush">
                    <div class="accordion-body text-secondary py-0">
                        @if (auth('admin')->user()->role === 'root')
                            <a href="{{ route('admin.subadmin.index') }}"
                                class="text-center text-secondary text-decoration-none border-bottom border-1 border-secondary border-opacity-25 d-inline-block w-100 h-100 p-3">
                                Admin accounts
                            </a>
                        @endif
                        <a href="{{ route('admin.user.index') }}"
                            class="text-center text-secondary text-decoration-none border-bottom border-1 border-secondary border-opacity-25 d-inline-block w-100 h-100 p-3">
                            User Accounts
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="accordion accordion-flush" id="accordionChartFlush">
            <div class="accordion-item">
                <button type="button" class="w-100 bg-dark text-secondary border-0 p-3" data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseCharts" aria-expanded="false" aria-controls="flush-collapseCharts">
                    Charts <i class="fa fa-angle-down"></i>
                </button>
                <div id="flush-collapseCharts" class="accordion-collapse collapse bg-dark rounded-0"
                    data-bs-parent="#accordionChartFlush">
                    <div class="accordion-body text-secondary py-0">
                        <a href="{{ route('admin.user.chart') }}"
                            class="text-center text-secondary text-decoration-none border-bottom border-1 border-secondary border-opacity-25 d-inline-block w-100 h-100 p-3">
                            Users
                        </a>
                        <a href="{{ route('admin.order.chart') }}"
                            class="text-center text-secondary text-decoration-none border-bottom border-1 border-secondary border-opacity-25 d-inline-block w-100 h-100 p-3">
                            Orders
                        </a>
                        <a href="{{ route('admin.books-sold.chart') }}"
                            class="text-center text-secondary text-decoration-none border-bottom border-1 border-secondary border-opacity-25 d-inline-block w-100 h-100 p-3">
                            Books Sold
                        </a>
                        <a href="{{ route('admin.review.chart') }}"
                            class="text-center text-secondary text-decoration-none border-bottom border-1 border-secondary border-opacity-25 d-inline-block w-100 h-100 p-3">
                            Reviews
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.book.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                All Books
            </a>
        </div>
        <div>
            <a href="{{ route('admin.category.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                All Categories
            </a>
        </div>
        <div>
            <a href="{{ route('admin.coupon.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                All Coupons
            </a>
        </div>
        <div>
            <a href="{{ route('admin.order.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                All Orders
            </a>
        </div>
        <div>
            <a href="{{ route('admin.author.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                All Authors
            </a>
        </div>
        <div>
            <a href="{{ route('admin.subadmin.edit', auth('admin')->id()) }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                Account Settings
            </a>
        </div>
        <div>
            <a href="{{ route('admin.logout') }}"
                class="text-center text-danger text-decoration-none d-inline-block w-100 h-100 p-3">
                Logout<i class="fa-solid fa-arrow-right-from-bracket ms-2 align-middle"></i>
            </a>
        </div>
    </div>
</div>
