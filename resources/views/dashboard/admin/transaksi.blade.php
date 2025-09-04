@extends('layouts.main')

@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-light fw-bold mb-0">Transaksi Produk</h1>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary text-light px-3 py-2 rounded-pill">
                            <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                <path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="M7 23l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>
                            </svg>
                            Monitoring Semua Gudang
                        </span>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Gudang</label>
                                <select name="gudang_id" class="form-select">
                                    <option value="">Semua Gudang</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ $gudangId == $gudang->id ? 'selected' : '' }}>
                                            {{ $gudang->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Bulan</label>
                                <select name="bulan" class="form-select">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'][$i-1] }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Tahun</label>
                                <select name="tahun" class="form-select">
                                    @for($i = date('Y')-2; $i <= date('Y'); $i++)
                                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Jenis</label>
                                <select name="jenis" class="form-select">
                                    <option value="semua" {{ $jenis == 'semua' ? 'selected' : '' }}>Semua</option>
                                    <option value="masuk" {{ $jenis == 'masuk' ? 'selected' : '' }}>Produk Masuk</option>
                                    <option value="keluar" {{ $jenis == 'keluar' ? 'selected' : '' }}>Produk Keluar</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100 fw-bold">
                                    <svg width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Filter Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-success" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Produk Masuk</h6>
                                        <h3 class="fw-bold text-success mb-0">{{ number_format($totalMasuk) }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-danger" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Produk Keluar</h6>
                                        <h3 class="fw-bold text-danger mb-0">{{ number_format($totalKeluar) }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-info" viewBox="0 0 24 24">
                                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/>
                                            <path d="M7 12h2v5H7zm4-3h2v8h-2zm4-3h2v11h-2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Selisih (Masuk - Keluar)</h6>
                                        <h3 class="fw-bold {{ $selisih >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                                            {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih) }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Grafik Transaksi Bulanan</h5>
                        <div id="transaksiChart" style="height: 300px;"></div>
                    </div>
                </div>

                <!-- Tabs for Data -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <ul class="nav nav-tabs nav-tabs-custom" id="transaksiTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $jenis == 'semua' || $jenis == 'masuk' ? 'active' : '' }}" id="masuk-tab" data-bs-toggle="tab" data-bs-target="#masuk" type="button" role="tab">
                                    <svg width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    Produk Masuk ({{ $produkMasuks->count() }})
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $jenis == 'keluar' ? 'active' : '' }}" id="keluar-tab" data-bs-toggle="tab" data-bs-target="#keluar" type="button" role="tab">
                                    <svg width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    Produk Keluar ({{ $produkKeluars->count() }})
                                </button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="transaksiTabContent">
                            <!-- Tab Produk Masuk -->
                            <div class="tab-pane fade {{ $jenis == 'semua' || $jenis == 'masuk' ? 'show active' : '' }}" id="masuk" role="tabpanel">
                                <div class="p-4">
                                    @if($produkMasuks->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Produk</th>
                                                        <th>Gudang</th>
                                                        <th>Jumlah</th>
                                                        <th>Kategori</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($produkMasuks as $masuk)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($masuk->tanggal_masuk)->format('d/m/Y') }}</td>
                                                        <td>
                                                            <div class="fw-semibold">{{ $masuk->produk->nama }}</div>
                                                            <small class="text-muted">{{ $masuk->produk->kemasan }} {{ $masuk->produk->isi_per_kemasan }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-primary text-light">{{ $masuk->gudang->nama }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="fw-bold text-success">{{ number_format($masuk->jumlah) }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $masuk->produk->kategori->nama }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <svg width="64" height="64" fill="currentColor" class="text-muted mb-3" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                            <h6 class="text-muted">Tidak ada data produk masuk</h6>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Tab Produk Keluar -->
                            <div class="tab-pane fade {{ $jenis == 'keluar' ? 'show active' : '' }}" id="keluar" role="tabpanel">
                                <div class="p-4">
                                    @if($produkKeluars->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Produk</th>
                                                        <th>Gudang</th>
                                                        <th>Jumlah</th>
                                                        <th>Kategori</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($produkKeluars as $keluar)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d/m/Y') }}</td>
                                                        <td>
                                                            <div class="fw-semibold">{{ $keluar->produk->nama }}</div>
                                                            <small class="text-muted">{{ $keluar->produk->kemasan }} {{ $keluar->produk->isi_per_kemasan }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-primary">{{ $keluar->gudang->nama }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="fw-bold text-danger">{{ number_format($keluar->jumlah) }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $keluar->produk->kategori->nama }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-5">
                                            <svg width="64" height="64" fill="currentColor" class="text-muted mb-3" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                            <h6 class="text-muted">Tidak ada data produk keluar</h6>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<!-- ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart data
    const chartData = @json($chartData);
    
    const options = {
        series: [{
            name: 'Produk Masuk',
            data: chartData.map(item => item.masuk),
            color: '#198754'
        }, {
            name: 'Produk Keluar',
            data: chartData.map(item => item.keluar),
            color: '#dc3545'
        }],
        chart: {
            type: 'area',
            height: 300,
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        fill: {
            type: 'gradient',
            gradient: {
                opacityFrom: 0.6,
                opacityTo: 0.1
            }
        },
        xaxis: {
            categories: chartData.map(item => item.bulan),
            labels: {
                style: {
                    colors: '#6c757d',
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    colors: '#6c757d',
                    fontSize: '12px'
                },
                formatter: function(value) {
                    return value.toLocaleString();
                }
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            labels: {
                colors: '#6c757d'
            }
        },
        grid: {
            borderColor: '#e9ecef',
            strokeDashArray: 4
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(value) {
                    return value.toLocaleString() + ' unit';
                }
            }
        }
    };

    const chart = new ApexCharts(document.querySelector("#transaksiChart"), options);
    chart.render();
});
</script>

<style>
.nav-tabs-custom .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    border-radius: 0;
    color: #6c757d;
    font-weight: 600;
    padding: 1rem 1.5rem;
    transition: all 0.2s ease;
}

.nav-tabs-custom .nav-link.active {
    color: #198754;
    border-bottom-color: #198754;
    background: transparent;
}

.nav-tabs-custom .nav-link:hover {
    color: #198754;
    border-bottom-color: #198754;
}

.card {
    transition: all 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #e9ecef;
}

@media (max-width: 991px) {
    .main-content { margin-left: 0; }
}
</style>

@endsection
