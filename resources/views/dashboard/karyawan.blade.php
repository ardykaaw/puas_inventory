@extends('layouts.main')

@section('content')
    <div class="container-xl mt-4">
        <div class="card bg-green-lt border-0 rounded-3">
            <div class="card-body">
                <h1 class="mb-4 text-success fw-bold">Halo, Karyawan di Gudang {{ $gudang->nama ?? '-' }}!</h1>
                
                <!-- Filter Bulanan -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3 text-success">Filter Periode</h6>
                                <form method="GET" class="d-flex align-items-center gap-3 flex-wrap">
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="form-label mb-0 fw-semibold">Bulan:</label>
                                        <select name="bulan" class="form-select" style="min-width:120px;">
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}"
                                                    {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                    {{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="form-label mb-0 fw-semibold">Tahun:</label>
                                        <select name="tahun" class="form-select" style="min-width:100px;">
                                            @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                                    {{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <button class="btn btn-success" type="submit">
                                        <i class="bi bi-funnel me-1"></i>Filter
                                    </button>
                                    <a href="{{ route('dashboard.karyawan') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-4 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-green">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                    <path d="M12 12l8 -4.5" />
                                    <path d="M12 12l0 9" />
                                    <path d="M12 12l-8 -4.5" />
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ number_format($totalStok) }}</h3>
                                <h4><span class="badge bg-green-lt">Total Stok</span></h4>
                                <small class="text-muted">Semua Periode</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-blue">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-down">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                    <path d="M8 12l4 4" />
                                    <path d="M12 8v8" />
                                    <path d="M16 12l-4 4" />
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ number_format($totalProdukMasuk) }}</h3>
                                <h4><span class="badge bg-azure-lt">Produk Masuk</span></h4>
                                <small class="text-muted">{{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-red">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-circle-arrow-up">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                    <path d="M12 8l-4 4" />
                                    <path d="M12 8v8" />
                                    <path d="M16 12l-4 -4" />
                                </svg>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ number_format($totalProdukKeluar) }}</h3>
                                <h4><span class="badge bg-red-lt">Produk Keluar</span></h4>
                                <small class="text-muted">{{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-lg-7 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="fw-bold mb-3">Grafik Produk Masuk & Keluar</h5>
                                <div id="produkApexChart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="fw-bold mb-3">Stok per Kategori</h5>
                                <div id="kategoriApexChart"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var optionsBar = {
            chart: {
                type: 'bar',
                height: 260,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 6,
                    columnWidth: '55%'
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            series: [{
                    name: 'Produk Masuk',
                    data: @json($chartDataMasuk)
                },
                {
                    name: 'Produk Keluar',
                    data: @json($chartDataKeluar)
                }
            ],
            xaxis: {
                categories: @json($chartLabels)
            },
            colors: ['#0d6efd', '#dc3545'],
            legend: {
                position: 'top'
            },
            fill: {
                opacity: 1
            },
            grid: {
                borderColor: '#e9f7ef',
                strokeDashArray: 4
            },
        };
        var chartBar = new ApexCharts(document.querySelector("#produkApexChart"), optionsBar);
        chartBar.render();

        var optionsDonut = {
            chart: {
                type: 'donut',
                height: 260
            },
            labels: @json($kategoriLabels),
            series: @json($kategoriSeries),
            colors: ['#198754', '#0d6efd', '#ffc107', '#6c757d'],
            legend: {
                position: 'bottom'
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                width: 0
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%'
                    }
                }
            },
        };
        var chartDonut = new ApexCharts(document.querySelector("#kategoriApexChart"), optionsDonut);
        chartDonut.render();
    </script>
@endsection
