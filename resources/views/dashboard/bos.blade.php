@extends('layouts.main')

@section('content')
    <div class="container-xl mt-4">
        <div class="card bg-green-lt border-0 rounded-3">
            <div class="card-body">
                <h1 class="mb-4 text-success fw-bold">Dashboard Admin - {{ auth()->user()->name ?? 'Admin' }}</h1>
                
                <!-- Alert Produk Tanpa Harga -->
                @php
                    $produkTanpaHarga = \App\Models\Produk::whereNull('harga_modal')->orWhereNull('harga_jual')->count();
                @endphp
                @if($produkTanpaHarga > 0)
                <div class="alert alert-warning border-0 shadow-sm mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="alert-heading fw-bold mb-1 text-warning">Produk Belum Memiliki Harga!</h6>
                            <p class="mb-0 text-dark">Ada <strong class="text-warning">{{ $produkTanpaHarga }}</strong> produk yang belum memiliki harga modal atau harga jual. 
                            <a href="{{ route('dashboard.admin.produk') }}" class="alert-link fw-bold text-warning">Klik di sini</a> untuk mengatur harga.</p>
                        </div>
                        <div class="ms-3">
                            <a href="{{ route('dashboard.admin.produk') }}" class="btn btn-warning btn-sm fw-bold">
                                <i class="bi bi-currency-dollar me-2"></i>Atur Harga
                            </a>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-green">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-box">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"></path>
                                    <path d="M12 12l8 -4.5"></path>
                                    <path d="M12 12l0 9"></path>
                                    <path d="M12 12l-8 -4.5"></path>
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ number_format($totalProduk ?? 0) }}</h3>
                                <h4><span class="badge bg-green-lt">Total Produk</span></h4>
                                <small class="text-muted">Unit tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-blue">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-tags">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M3 7v4a2 2 0 0 0 2 2h4l5 -5a2 2 0 0 0 -2 -2h-4l-5 5a2 2 0 0 0 0 0"></path>
                                    <path d="M13 7v4a2 2 0 0 0 2 2h4l5 -5a2 2 0 0 0 -2 -2h-4l-5 5a2 2 0 0 0 0 0"></path>
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $totalKategori ?? 0 }}</h3>
                                <h4><span class="badge bg-azure-lt">Total Kategori</span></h4>
                                <small class="text-muted">Kategori tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-orange">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M4 21v-13a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v13"></path>
                                    <path d="M9 21v-8a3 3 0 0 1 6 0v8"></path>
                                    <path d="M10 9h4"></path>
                                    <path d="M10 12h4"></path>
                                    <path d="M10 15h4"></path>
                                    <path d="M10 18h4"></path>
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $totalGudang ?? 0 }}</h3>
                                <h4><span class="badge bg-orange-lt">Total Gudang</span></h4>
                                <small class="text-muted">Gudang tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-azure">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 7a5 5 0 0 1 7 0a5 5 0 0 1 7 0"></path>
                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                                    <path d="M8.5 13.5m-2.5 0a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0"></path>
                                    <path d="M20 21v-2a4 4 0 0 0 -3 -3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $totalKaryawan ?? 0 }}</h3>
                                <h4><span class="badge bg-azure-lt">Total Karyawan</span></h4>
                                <small class="text-muted">Karyawan tersedia</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-bold text-dark">
                                        <i class="bi bi-bar-chart me-2 text-primary"></i>
                                        Grafik Penjualan Bulanan {{ date('Y') }}
                                    </h5>
                                    <a href="/dashboard/laporan" class="btn btn-outline-primary btn-sm rounded-pill">
                                        <i class="bi bi-arrow-right me-1"></i>
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div id="chartPenjualan" style="height:300px;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
                                    Stok Menipis
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
                                    <div class="d-flex flex-column gap-3">
                                        @foreach($lowStockProducts as $item)
                                            <div class="d-flex justify-content-between align-items-center p-3 {{ $item->jumlah < 5 ? 'bg-danger' : 'bg-warning' }} bg-opacity-10 rounded-3">
                                                <div>
                                                    <div class="fw-bold text-light">{{ $item->produk->nama ?? 'N/A' }}</div>
                                                    <small class="text-light">{{ $item->produk->kategori->nama ?? 'N/A' }} - {{ $item->gudang->nama ?? 'N/A' }}</small>
                                                </div>
                                                <span class="badge {{ $item->jumlah < 5 ? 'bg-danger' : 'bg-warning' }} text-white rounded-pill fw-bold">{{ $item->jumlah ?? 0 }} Unit</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                        <p class="mb-0 mt-2 text-success fw-semibold">Semua stok aman!</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="bi bi-star me-2 text-success"></i>
                                    Produk Terlaris
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="border-0">Ranking</th>
                                                <th class="border-0">Produk</th>
                                                <th class="border-0">Kategori</th>
                                                <th class="border-0 text-center">Total Stok</th>
                                                <th class="border-0 text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($topProducts) && $topProducts->count() > 0)
                                                @foreach($topProducts as $index => $item)
                                                <tr>
                                                    <td class="align-middle">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:32px;height:32px;">
                                                                <span class="fw-bold text-light">{{ $index + 1 }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle">
                                                        <div class="fw-semibold">{{ $item->produk->nama ?? 'N/A' }}</div>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="badge bg-light text-dark">{{ $item->produk->kategori->nama ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <span class="fw-bold text-success">{{ number_format($item->total_stok ?? 0) }} Unit</span>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        @if(($item->total_stok ?? 0) > 100)
                                                            <span class="badge bg-success text-light">Stok Tinggi</span>
                                                        @elseif(($item->total_stok ?? 0) > 50)
                                                            <span class="badge bg-warning text-light">Stok Sedang</span>
                                                        @else
                                                            <span class="badge bg-danger text-light">Stok Rendah</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                                        <p class="mb-0 mt-2 text-muted">Belum ada data produk</p>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart data from controller
    const monthlyData = @json($monthlySales ?? []);
    
    if (monthlyData && monthlyData.length > 0) {
        var chartPenjualan = new ApexCharts(document.querySelector('#chartPenjualan'), {
        chart: { 
            type: 'bar', 
            height: 280, 
            toolbar: { show: false },
            animations: { enabled: true, easing: 'easeinout', speed: 800 }
        },
        plotOptions: { 
            bar: { 
                horizontal: false, 
                borderRadius: 8, 
                columnWidth: '60%',
                distributed: false
            } 
        },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        series: [
            { 
                name: 'Unit Terjual', 
                data: monthlyData.map(item => item.unit)
            }
        ],
        xaxis: { 
            categories: monthlyData.map(item => item.bulan),
            labels: { style: { colors: '#6c757d' } }
        },
        yaxis: { 
            labels: { style: { colors: '#6c757d' } },
            title: { text: 'Unit Terjual' }
        },
        colors: ['#198754'],
        legend: { 
            position: 'top',
            labels: { colors: '#6c757d' }
        },
        fill: { opacity: 1 },
        grid: { 
            borderColor: '#e9ecef', 
            strokeDashArray: 4,
            xaxis: { lines: { show: true } },
            yaxis: { lines: { show: true } }
        },
        tooltip: {
            theme: 'light',
            style: { fontSize: '12px' },
            y: {
                formatter: function(val) {
                    return val + " Unit"
                }
            }
        }
    });
        chartPenjualan.render();
    } else {
        // Show message if no data
        document.querySelector('#chartPenjualan').innerHTML = '<div class="text-center text-muted py-4"><i class="bi bi-bar-chart" style="font-size: 3rem;"></i><p class="mb-0 mt-2">Belum ada data penjualan</p></div>';
    }
});
</script>

<style>
.card {
    transition: all 0.2s ease;
    overflow: hidden;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}
.btn {
    transition: all 0.2s ease;
}
.btn:hover {
    transform: translateY(-1px);
}
.badge {
    font-size: 0.75em;
}
.table > :not(caption) > * > * {
    border-bottom: 1px solid #dee2e6;
}
.table-hover > tbody > tr:hover {
    background-color: #f8f9fa;
}
@media (max-width: 991px) {
    .main-content { margin-left: 0; }
}
</style>

@endsection
