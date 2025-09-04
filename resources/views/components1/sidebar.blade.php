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
                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-layout-grid"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M14 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /></svg>',
            ],
            [
                'label' => 'Produk',
                'url' => '/dashboard/produk',
                'icon' =>
                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-box"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" /><path d="M12 12l8 -4.5" /><path d="M12 12l0 9" /><path d="M12 12l-8 -4.5" /></svg>',
            ],
            [
                'label' => 'Lihat Stok Gudang',
                'url' => '/dashboard/stok-gudang',
                'icon' =>
                    '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-home"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>',
            ],
        ];
    }
@endphp
<!-- Sidebar -->
<aside class="navbar navbar-vertical navbar-expand-lg">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        @include('components.navbrand')
        <div class="navbar-nav flex-row d-lg-none">
            @include('components.profil')
        </div>
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3 px-2 dropdown-menu">
                @foreach ($menus as $menu)
                    <a class="nav-link mb-2 text-success sidebar-menu-item {{ request()->is(ltrim($menu['url'], characters: '/')) ? 'aktif' : '' }}"
                        href="{{ $menu['url'] }}">
                        {!! $menu['icon'] !!}
                        <span class="nav-link-title text-success ms-2 d-flex align-items-center justify-content-between w-100">
                            <span>{{ $menu['label'] }}</span>
                            @if (isset($menu['badge']) && $menu['badge'] > 0)
                                <span class="badge bg-danger text-white rounded-pill">{{ $menu['badge'] }}</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </ul>
        </div>
    </div>
</aside>
