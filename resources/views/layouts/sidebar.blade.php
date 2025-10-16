<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-white my-2"
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand px-4 py-3 m-0" href="https://demos.creative-tim.com/material-dashboard/pages/dashboard"
            target="_blank">
            <img src="{{ asset('template-admin/assets/img/logo-ct-dark.png') }}" class="navbar-brand-img" width="26"
                height="26" alt="main_logo">
            <span class="ms-1 text-sm text-dark">Lab Equipment</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link @yield('dashboard')" href="{{ route('admin.dashboard') }}">
                    <i class="material-symbols-rounded opacity-5">dashboard</i>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('equipment_category')" href="{{ route('admin.equipment_categories.index') }}">
                    <i class="material-symbols-rounded opacity-5">category</i>
                    <span class="nav-link-text ms-1">Kategori Alat</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('equipment_location')" href="{{ route('admin.equipment_locations.index') }}">
                    <i class="material-symbols-rounded opacity-5">location_on</i>
                    <span class="nav-link-text ms-1">Lokasi Alat</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('equipment')" href="{{ route('admin.equipments.index') }}">
                    <i class="material-symbols-rounded opacity-5">build</i>
                    <span class="nav-link-text ms-1">Alat</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('loans')" href="{{ route('admin.borrowing_transactions.index') }}">
                    <i class="material-symbols-rounded opacity-5">receipt_long</i>
                    <span class="nav-link-text ms-1">Loans</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('user')" href="{{ route('admin.users.index') }}">
                    <i class="material-symbols-rounded opacity-5">person</i>
                    <span class="nav-link-text ms-1">User</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('repots')" href="{{ route('admin.reports.index') }}">
                    <i class="material-symbols-rounded opacity-5">bar_chart</i>
                    <span class="nav-link-text ms-1">Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link @yield('settings')" href="#">
                    <i class="material-symbols-rounded opacity-5">settings</i>
                    <span class="nav-link-text ms-1">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
