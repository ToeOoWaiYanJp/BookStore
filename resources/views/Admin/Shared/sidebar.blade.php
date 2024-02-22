<div class="offcanvas offcanvas-start" tabindex="-1" id="adminTabsCanvas" aria-labelledby="adminTabsCanvasLabel">
    <div class="offcanvas-header bg-dark justify-content-end">
        <button type="button" class="btn text-white-50" data-bs-dismiss="offcanvas" aria-label="Close"><i
                class="fa-solid fa-xmark fa-2x"></i></button>
    </div>
    <div class="offcanvas-body bg-dark p-0">
        <div>
            <a href="{{ route('admin.index') }}" class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                Dashboard
            </a>
        </div>
        <div>
            <a href="{{ route('admin.subadmin.index') }}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                Admin accounts
            </a>
        </div>
        <div>
            <a href="{{route('admin.user.index')}}"
                class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                User accounts
            </a>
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
            <a href="index.php?allorders"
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
            <a href="#" class="text-center text-secondary text-decoration-none d-inline-block w-100 h-100 p-3">
                Account Settings
            </a>
        </div>
        <div>
            <a href="{{ route('admin.logout') }}" class="text-center text-danger text-decoration-none d-inline-block w-100 h-100 p-3">
                Logout<i class="fa-solid fa-arrow-right-from-bracket ms-2 align-middle"></i>
            </a>
        </div>
    </div>
</div>
