<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 sticky-top" style="border-radius:1rem; top:0; z-index:1040;">
    <div class="container-fluid">
        <!-- Mobile sidebar toggle -->
        <button class="btn btn-outline-success d-md-none me-3 navbar-toggler" onclick="showSidebarMobile()" type="button">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        
        <!-- Brand -->
        <span class="navbar-brand d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-25 rounded-circle" style="width:40px;height:40px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-box"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>
            </span>
            <span class="fw-bold text-success fs-5">PUAS Inventory</span>
        </span>
        
        <!-- Right side menu -->
        <div class="navbar-nav ms-auto">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="d-flex align-items-center justify-content-center bg-success bg-opacity-25 rounded-circle" style="width: 36px; height: 36px;">
                        <i class="bi bi-person text-success" style="font-size: 1.3rem;"></i>
                    </div>
                    <span class="fw-semibold">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><h6 class="dropdown-header fw-bold text-success">Menu</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<style>
.navbar {
    border-bottom: 1px solid #e9ecef;
    background: #fff !important;
    border-radius: 12px; /* Ini akan di-override oleh inline style border-radius:1rem; */
    margin-bottom: 1rem;
}

.navbar-brand {
    font-size: 1.25rem;
    letter-spacing: 0.5px;
}

.dropdown-menu {
    border-radius: 12px;
    border: 1px solid #e9ecef;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.dropdown-item:hover {
    background-color: #e9f7ef;
    color: #198754;
}

.dropdown-header {
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Navbar untuk mobile */
@media (max-width: 991px) {
    .navbar {
        margin-bottom: 0.5rem;
    }
}
</style>
