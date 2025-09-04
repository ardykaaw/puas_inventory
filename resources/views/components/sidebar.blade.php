@php
    $user = Auth::user();
    $menus = [];
    if ($user && $user->role === 'bos') {
        $menus = [
            [
                'label' => 'Dashboard',
                'url' => '/dashboard/bos',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-home" viewBox="0 0 24 24"><path d="M3 9.5V21h6v-6h6v6h6V9.5L12 3Z"/></svg>',
            ],
            [
                'label' => 'Manajemen Produk',
                'url' => '/dashboard/admin/produk',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-box" viewBox="0 0 24 24"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
                'badge' => \App\Models\Produk::whereNull('harga_modal')->orWhereNull('harga_jual')->count(),
            ],
            [
                'label' => 'Manajemen Gudang',
                'url' => '/dashboard/gudang',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-warehouse" viewBox="0 0 24 24"><path d="M3 9.5V21h18V9.5L12 3Z"/><path d="M9 22V12h6v10"/></svg>',
            ],

            [
                'label' => 'Stok Gudang',
                'url' => '/dashboard/admin/stok-gudang',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-warehouse" viewBox="0 0 24 24"><path d="M3 9.5V21h18V9.5L12 3Z"/><path d="M9 22V12h6v10"/></svg>',
            ],
            [
                'label' => 'Transaksi Produk',
                'url' => '/dashboard/transaksi',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-repeat" viewBox="0 0 24 24"><path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>',
            ],
            [
                'label' => 'Laporan Penjualan & Profit Bulanan',
                'url' => '/dashboard/laporan',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bar-chart" viewBox="0 0 24 24"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-6"/></svg>',
            ],
            [
                'label' => 'Manajemen User/Karyawan',
                'url' => '/dashboard/user',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            ],
            [
                'label' => 'Pengaturan',
                'url' => '/dashboard/pengaturan',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 8 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 5 15.4a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 5 8.6a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 8 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09c0 .66.39 1.26 1 1.51a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.66 0 1.26.39 1.51 1H21a2 2 0 0 1 0 4h-.09c-.25 0-.48.09-.68.21z"/></svg>',
            ],
        ];
    } elseif ($user && $user->role === 'karyawan') {
        $menus = [
            [
                'label' => 'Dashboard',
                'url' => '/dashboard/karyawan',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-home" viewBox="0 0 24 24"><path d="M3 9.5V21h6v-6h6v6h6V9.5L12 3Z"/></svg>',
            ],
            [
                'label' => 'Produk',
                'url' => '/dashboard/produk',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-box" viewBox="0 0 24 24"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>',
            ],
            [
                'label' => 'Lihat Stok Gudang',
                'url' => '/dashboard/stok-gudang',
                'icon' =>
                    '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#198754" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-warehouse" viewBox="0 0 24 24"><path d="M3 9.5V21h18V9.5L12 3Z"/><path d="M9 22V12h6v10"/></svg>',
            ],
        ];
    }
@endphp
<style>
    .sidebar-modern {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 100%;
        z-index: 1030;
        border: 1px solid #e5e7eb;
        border-radius: 1rem 0 0 1rem;
        box-shadow: 0 2px 12px 0 rgba(34, 139, 34, 0.06);
        background: #fff;
        padding: 2rem 1rem 2.5rem 1rem;
        width: 220px;
        display: flex;
        flex-direction: column;
        padding-bottom: 2.5rem;
    }

    .sidebar-logo {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 2.5rem;
    }

    .sidebar-logo .logo-icon {
        color: #198754;
        height: 48px;
        margin-bottom: 0.5rem;
    }

    .sidebar-logo .logo-title {
        font-weight: 700;
        color: #198754;
        font-size: 1.2rem;
        letter-spacing: 1px;
    }

    .sidebar-modern .nav-link {
        color: #198754;
        font-weight: 600;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        transition: background 0.18s, color 0.18s;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .sidebar-modern .nav-link.active,
    .sidebar-modern .nav-link:hover {
        background: #e9f7ef;
        color: #145c32;
        text-decoration: none;
    }

    .sidebar-modern .sidebar-menu-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    .sidebar-modern .sidebar-logout {
        flex-shrink: 0;
    }

    /* Badge styling */
    .sidebar-modern .badge {
        font-size: 0.7rem;
        padding: 0.4em 0.6em;
        border-radius: 10px;
        font-weight: 600;
        margin-left: auto;
    }

    @media (max-width: 991px) {
        .sidebar-modern {
            position: fixed !important;
            left: 0;
            top: 0;
            height: 100vh;
            z-index: 1055;
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(.4, 0, .2, 1);
            box-shadow: 0 2px 12px 0 rgba(34, 139, 34, 0.16);
        }

        .sidebar-modern.show {
            transform: translateX(0);
        }

        .sidebar-backdrop {
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.2);
            z-index: 1050;
        }
    }
</style>
<div id="sidebarMobileBackdrop" class="sidebar-backdrop d-none"></div>
<aside id="sidebarMobile" class="sidebar-modern">
    <div class="d-lg-none d-flex justify-content-end mb-3">
        <button class="btn btn-outline-danger btn-sm" onclick="hideSidebarMobile()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="sidebar-logo">
        <span class="logo-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-box-icon lucide-box">
                <path
                    d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                <path d="m3.3 7 8.7 5 8.7-5" />
                <path d="M12 22V12" />
            </svg>
        </span>
        <span class="logo-title">PUAS Inventory</span>
    </div>
    <div class="sidebar-menu-scroll" style="flex:1 1 auto; min-height:0; overflow-y:auto;">
        <ul class="nav flex-column gap-2 mb-0">
            @foreach ($menus as $menu)
                <li class="nav-item">
                    <a class="nav-link {{ request()->is(ltrim($menu['url'], '/')) ? 'active' : '' }}"
                        href="{{ $menu['url'] }}">
                        {!! $menu['icon'] !!}
                        <span>{{ $menu['label'] }}</span>
                        @if (isset($menu['badge']) && $menu['badge'] > 0)
                            <span class="badge bg-danger ms-auto">{{ $menu['badge'] }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="sidebar-logout mt-auto pt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger w-100 fw-bold" style="border-radius:0.5rem;">Logout</button>
        </form>
    </div>
</aside>
<script>
    function showSidebarMobile() {
        document.getElementById('sidebarMobile').classList.add('show');
        document.getElementById('sidebarMobileBackdrop').classList.remove('d-none');
    }

    function hideSidebarMobile() {
        document.getElementById('sidebarMobile').classList.remove('show');
        document.getElementById('sidebarMobileBackdrop').classList.add('d-none');
    }
    document.addEventListener('DOMContentLoaded', function() {
        // Hamburger menu trigger
        document.querySelectorAll('.navbar-toggler').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                showSidebarMobile();
            });
        });
        document.getElementById('sidebarMobileBackdrop').addEventListener('click', hideSidebarMobile);
    });
</script>
