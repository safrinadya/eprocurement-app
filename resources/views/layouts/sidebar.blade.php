<ul class="navbar-nav sidebar shadow"
    style="background:#B7D8F7; min-height:100vh; width:260px;">

   {{-- Logo --}}
<a href="{{ route('dashboard') }}"
    class="sidebar-brand d-flex align-items-center justify-content-center py-4 text-decoration-none">

    <img src="{{ asset('img/Logo.png') }}"
        alt="Logo E-Procurement"
        style="width:55px; height:55px; object-fit:contain;">

    <div class="ms-2">

         <h6 class="mb-0 fw-bold text-dark">
            E-Procurement
        </h6>

    </div>

</a>

<hr class="sidebar-divider my-2">

    {{-- Dashboard --}}
    <li class="nav-item mt-3">

        <a href="{{ route('dashboard') }}"
            class="nav-link d-flex align-items-center mx-2 rounded-3 bg-white">

            <i class="fas fa-th-large text-dark me-3"></i>

            <span class="text-dark">
                Dashboard
            </span>

        </a>

    </li>

    {{-- Kelola Pengguna --}}
    <li class="nav-item mt-2">

        <a href="#"
            class="nav-link d-flex align-items-center mx-2 rounded-3">

            <i class="fas fa-user text-dark me-3"></i>

            <span class="text-dark">
                Kelola Pengguna
            </span>

        </a>

    </li>

    {{-- Verifikasi Vendor --}}
    <li class="nav-item mt-2">

        <a href="#"
            class="nav-link d-flex align-items-center mx-2 rounded-3">

            <i class="fas fa-users text-dark me-3"></i>

            <span class="text-dark">
                Verifikasi Vendor
            </span>

        </a>

    </li>

    {{-- Barang --}}
    <li class="nav-item mt-2">

        <a href="#"
            class="nav-link d-flex align-items-center mx-2 rounded-3">

            <i class="fas fa-shopping-cart text-dark me-3"></i>

            <span class="text-dark">
                Kelola Barang & Jasa
            </span>

        </a>

    </li>

</ul>