@extends('layouts.main')

@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-dark fw-bold mb-0">Laporan Penjualan & Profit Bulanan</h1>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary text-light px-3 py-2 rounded-pill">
                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                <path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-6"/>
                            </svg>
                            Periode: {{ $tahun !== 'semua' ? $tahun : 'Semua Tahun' }}
                        </span>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('dashboard.laporan') }}" class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label for="bulan" class="form-label fw-semibold">Bulan</label>
                                <select class="form-select" id="bulan" name="bulan">
                                    <option value="semua" {{ $bulan === 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                                    @foreach($availableMonths as $month)
                                        <option value="{{ $month['value'] }}" {{ $bulan == $month['value'] ? 'selected' : '' }}>
                                            {{ $month['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="tahun" class="form-label fw-semibold">Tahun</label>
                                <select class="form-select" id="tahun" name="tahun">
                                    <option value="semua" {{ $tahun === 'semua' ? 'selected' : '' }}>Semua Tahun</option>
                                    @foreach($availableYears as $year)
                                        <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="kategori" class="form-label fw-semibold">Kategori</label>
                                <select class="form-select" id="kategori" name="kategori">
                                    <option value="semua" {{ $kategori === 'semua' ? 'selected' : '' }}>Semua Kategori</option>
                                    @foreach($availableCategories as $id => $nama)
                                        <option value="{{ $id }}" {{ $kategori == $id ? 'selected' : '' }}>
                                            {{ $nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold w-100">
                                    <svg width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v2.586a1 1 0 0 1-.293.707l-6.414 6.414a1 1 0 0 0-.293.707V17l-4 4v-6.586a1 1 0 0 0-.293-.707L3.293 7.293A1 1 0 0 1 3 6.586V4z"/>
                                    </svg>
                                    Filter Laporan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-success" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Penjualan {{ $tahun !== 'semua' ? $tahun : 'Total' }}</h6>
                                        <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalPenjualan / 1000000, 1) }}M</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-primary" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Profit {{ $tahun !== 'semua' ? $tahun : 'Total' }}</h6>
                                        <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalProfit / 1000000, 1) }}M</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-warning" viewBox="0 0 24 24">
                                            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m6 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Produk Terjual</h6>
                                        <h4 class="fw-bold text-dark mb-0">{{ number_format($totalUnit) }} Unit</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-info" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Profit Margin</h6>
                                        <h4 class="fw-bold text-dark mb-0">{{ number_format($profitMargin, 1) }}%</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="row g-4">
                    <!-- Sales & Profit Chart -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-bold text-dark">
                                        <svg width="18" height="18" fill="currentColor" class="me-2 text-primary" viewBox="0 0 24 24">
                                            <path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-6"/>
                                        </svg>
                                        Grafik Penjualan & Profit Bulanan
                                    </h5>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary btn-sm active" id="btnBulanan">Bulanan</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="btnTahunan">Tahunan</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div id="salesChart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Category Profit Chart -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <svg width="18" height="18" fill="currentColor" class="me-2 text-info" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                    Profit per Kategori
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div id="categoryChart" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
// Sales Chart Data
const monthlyData = @json($monthlyData);
const categoryData = @json($categoryData);

// Sales & Profit Chart
let salesChart = new ApexCharts(document.querySelector("#salesChart"), {
    chart: {
        type: 'bar',
        height: 400,
        toolbar: {
            show: false
        }
    },
    series: [{
        name: 'Penjualan',
        data: monthlyData.map(item => item.penjualan / 1000000)
    }, {
        name: 'Profit',
        data: monthlyData.map(item => item.profit / 1000000)
    }],
    xaxis: {
        categories: monthlyData.map(item => item.bulan),
        labels: {
            style: {
                colors: '#6c757d',
                fontSize: '12px'
            }
        }
    },
    yaxis: [{
        title: {
            text: 'Penjualan (Rp M)',
            style: {
                color: '#198754'
            }
        },
        labels: {
            style: {
                colors: '#198754'
            }
        }
    }, {
        opposite: true,
        title: {
            text: 'Profit (Rp M)',
            style: {
                color: '#0d6efd'
            }
        },
        labels: {
            style: {
                colors: '#0d6efd'
            }
        }
    }],
    colors: ['#198754', '#0d6efd'],
    legend: {
        position: 'top',
        horizontalAlign: 'center'
    },
    dataLabels: {
        enabled: false
    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
        }
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    fill: {
        opacity: 1
    },
    tooltip: {
        y: [{
            formatter: function (val) {
                return "Rp " + val.toFixed(1) + "M"
            }
        }, {
            formatter: function (val) {
                return "Rp " + val.toFixed(1) + "M"
            }
        }]
    }
});

salesChart.render();

// Category Chart
let categoryChart = new ApexCharts(document.querySelector("#categoryChart"), {
    chart: {
        type: 'donut',
        height: 400
    },
    series: categoryData.map(item => item.profit / 1000000),
    labels: categoryData.map(item => item.kategori),
    colors: ['#198754', '#0d6efd', '#ffc107', '#6c757d'],
    legend: {
        position: 'bottom'
    },
    plotOptions: {
        pie: {
            donut: {
                size: '60%',
                labels: {
                    show: true,
                    total: {
                        show: true,
                        label: 'Total Profit',
                        formatter: function (w) {
                            return "Rp " + w.globals.seriesTotals.reduce((a, b) => a + b, 0).toFixed(1) + "M"
                        }
                    }
                }
            }
        }
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "Rp " + val.toFixed(1) + "M"
            }
        }
    }
});

categoryChart.render();

// Chart toggle functionality
document.getElementById('btnBulanan').addEventListener('click', function() {
    this.classList.add('active');
    document.getElementById('btnTahunan').classList.remove('active');
    // Here you can add logic to switch to monthly view
});

document.getElementById('btnTahunan').addEventListener('click', function() {
    this.classList.add('active');
    document.getElementById('btnBulanan').classList.remove('active');
    // Here you can add logic to switch to yearly view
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
.form-control:focus,
.form-select:focus {
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    border-color: #0d6efd;
}
.btn-group .btn.active {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
}
.btn-group .btn {
    border-radius: 0.375rem !important;
}
.btn-group .btn:first-child {
    border-top-right-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
}
.btn-group .btn:last-child {
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
}
@media (max-width: 991px) {
    .main-content { margin-left: 0; }
    .card-body { padding: 1rem !important; }
    #salesChart, #categoryChart { height: 300px !important; }
}
</style>

@endsection
