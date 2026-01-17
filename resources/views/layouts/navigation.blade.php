<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color: #4682B4; padding: 0.6rem 2rem;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-6 d-flex align-items-center" href="{{ route('dashboard') }}">
            <i class="fas fa-warehouse me-2"></i>
            SIMBARA (Sistem Inventaris Barang Desa Rakyat)
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item px-1">
                    <a class="nav-link text-white small {{ request()->routeIs('dashboard') ? 'active-bubble' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item px-1">
                    <a class="nav-link text-white small {{ request()->routeIs('barang.*') ? 'active-bubble' : '' }}" href="{{ route('barang.index') }}">
                        <i class="fas fa-box me-1"></i> Barang
                    </a>
                </li>
                <li class="nav-item px-1">
                    <a class="nav-link text-white small {{ request()->routeIs('kategori.*') ? 'active-bubble' : '' }}" href="{{ route('kategori.index') }}">
                        <i class="fas fa-list me-1"></i> Kategori
                    </a>
                </li>
                
                <li class="nav-item px-1">
                    <a class="nav-link text-white small {{ request()->routeIs('peminjaman.*') ? 'active-bubble' : '' }}" href="{{ route('peminjaman.index') }}">
                        <i class="fas fa-hand-holding me-1"></i> Peminjaman
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout-clean text-white small border-0 py-2 px-3 d-flex align-items-center" 
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="fas fa-sign-out-alt me-1"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    
    .active-bubble {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        font-weight: 600;
        padding: 8px 18px !important;
    }

    .nav-link {
        transition: all 0.3s ease;
    }

    .nav-link:hover:not(.active-bubble) {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
    }

    .btn-logout-clean {
        background: transparent;
        transition: all 0.3s ease;
        cursor: pointer;
        color: white;
        border-radius: 12px;
    }

    .btn-logout-clean:hover, .btn-logout-clean:active {
        background: rgba(255, 255, 255, 0.2) !important;
        font-weight: 600;
    }
</style>