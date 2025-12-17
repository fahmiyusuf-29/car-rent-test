<!-- Sidebar Start -->
<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="index.html" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary">RENT CAR</h3>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="{{ asset('assets/img/' . (auth()->user()->avatar ?? 'mukaganteng.jpg')) }}" alt=""
                    style="width: 40px; height: 40px; object-fit: cover;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                <span>{{ auth()->user()->role }}</span>
            </div>
        </div>
        <div class="navbar-nav w-100">
            <a href="{{ route('home-pelanggan') }}" class="nav-item nav-link {{ request()->routeIs('home-pelanggan') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i>Sewa Mobil
            </a>
            <a href="{{ route('transaksi-saya') }}" class="nav-item nav-link {{ request()->routeIs('transaksi-saya') ? 'active' : '' }}">
                <i class="fa fa-file-invoice me-2"></i>Transaksi Saya
            </a>
        </div>
    </nav>
</div>
<!-- Sidebar End -->
