@extends('layouts.main')

@section('content')
    <div class="container-xl mt-4">
        <div class="card bg-green-lt border-0 rounded-3">
            <div class="card-body">
                <h1 class="mb-4 text-success fw-bold">Halo, Karyawan di Gudang {{ $nama_gudang ?? '-' }}!</h1>
                <div class="row mb-4">
                    <div class="col-4 mb-3">
                        <div class="card border-0">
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
                                <h3 class="fw-bold mb-1">1.250</h3>
                                <h4><span class="badge bg-green-lt">Total Stok</span></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <div class="card border-0">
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
                                <h3 class="fw-bold mb-1">320</h3>
                                <h4><span class="badge bg-azure-lt">Produk Masuk</span></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <div class="card border-0">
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
                                <h3 class="fw-bold mb-1">210</h3>
                                <h4><span class="badge bg-red-lt">Produk Keluar</span></h4>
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
@endsection
