@extends('layouts.main')
@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <h1 class="mb-4 text-success fw-bold">Transaksi Produk</h1>
                <ul class="nav nav-tabs nav-justified mb-4 produk-tab-anim" id="transaksiTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="produk-masuk-tab" data-bs-toggle="tab" data-bs-target="#produk-masuk" type="button" role="tab" aria-controls="produk-masuk" aria-selected="true">
                            <i class="bi bi-box-arrow-in-down me-1"></i><span class="fw-bold">Produk Masuk</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="produk-keluar-tab" data-bs-toggle="tab" data-bs-target="#produk-keluar" type="button" role="tab" aria-controls="produk-keluar" aria-selected="false">
                            <i class="bi bi-box-arrow-up me-1"></i><span class="fw-bold">Produk Keluar</span>
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="transaksiTabContent">
                    <div class="tab-pane fade show active" id="produk-masuk" role="tabpanel" aria-labelledby="produk-masuk-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                <select name="bulan" class="form-select" style="min-width:120px;">
                                    <option value="">Semua Bulan</option>
                                    @for($i=1;$i<=12;$i++)
                                        <option value="{{ sprintf('%02d',$i) }}">{{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                                    @endfor
                                </select>
                                <select name="tahun" class="form-select" style="min-width:100px;">
                                    <option value="">Semua Tahun</option>
                                    @for($y = date('Y')-2; $y <= date('Y'); $y++)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                                <button class="btn btn-outline-success" type="submit">Filter</button>
                            </form>
                            <button class="btn btn-success rounded-3 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Produk Masuk</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless align-middle rounded-4 shadow-sm overflow-hidden produk-table w-100">
                                <thead class="table-success sticky-top">
                                    <tr>
                                        <th style="min-width:40px" class="text-center">No</th>
                                        <th>Nama Produk</th>
                                        <th>Jumlah</th>
                                        <th class="text-center">Tanggal Masuk</th>
                                        <th>Gudang</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i=1;$i<=10;$i++)
                                    <tr>
                                        <td class="text-center text-muted fw-semibold">{{ $i }}</td>
                                        <td class="fw-semibold text-success">Produk {{ $i }}</td>
                                        <td>20</td>
                                        <td class="text-center text-secondary"><span class="badge bg-primary bg-opacity-25 text-primary fw-semibold">2024-06-0{{ $i }}</span></td>
                                        <td>Gudang Utama</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="produk-keluar" role="tabpanel" aria-labelledby="produk-keluar-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                <select name="bulan" class="form-select" style="min-width:120px;">
                                    <option value="">Semua Bulan</option>
                                    @for($i=1;$i<=12;$i++)
                                        <option value="{{ sprintf('%02d',$i) }}">{{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                                    @endfor
                                </select>
                                <select name="tahun" class="form-select" style="min-width:100px;">
                                    <option value="">Semua Tahun</option>
                                    @for($y = date('Y')-2; $y <= date('Y'); $y++)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                                <button class="btn btn-outline-danger" type="submit">Filter</button>
                            </form>
                            <button class="btn btn-danger rounded-3 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Produk Keluar</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless align-middle rounded-4 shadow-sm overflow-hidden produk-table w-100">
                                <thead class="table-danger sticky-top">
                                    <tr>
                                        <th style="min-width:40px" class="text-center">No</th>
                                        <th>Nama Produk</th>
                                        <th>Jumlah</th>
                                        <th class="text-center">Tanggal Keluar</th>
                                        <th>Gudang</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i=1;$i<=10;$i++)
                                    <tr>
                                        <td class="text-center text-muted fw-semibold">{{ $i }}</td>
                                        <td class="fw-semibold text-danger">Produk {{ $i }}</td>
                                        <td>10</td>
                                        <td class="text-center text-secondary"><span class="badge bg-danger bg-opacity-25 text-danger fw-semibold">2024-06-0{{ $i }}</span></td>
                                        <td>Gudang Utama</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1" title="Edit"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabLinks = document.querySelectorAll('.produk-tab-anim .nav-link');
        tabLinks.forEach(link => {
            link.addEventListener('show.bs.tab', function(e) {
                const tabPane = document.querySelector(e.target.dataset.bsTarget);
                if(tabPane) {
                    tabPane.style.opacity = 0;
                    setTimeout(() => { tabPane.style.opacity = 1; }, 120);
                }
            });
        });
    });
</script>
@endsection

