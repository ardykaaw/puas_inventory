@extends('layouts.main')

@section('content')
    <div class="container-xl mt-4">
        <div class="card bg-green-lt border-0 rounded-3">
            <div class="card-body">
                
                <h1 class="mb-4 text-success fw-bold">Stok Gudang - {{ auth()->user()->gudang->nama ?? 'Gudang' }}</h1>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-green">
                                <i class="bi bi-box" style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $totalProduk }}</h3>
                                <h4><span class="badge bg-green-lt">Total Produk</span></h4>
                                <small class="text-muted">Produk tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-blue">
                                <i class="bi bi-stack" style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $totalStok }}</h3>
                                <h4><span class="badge bg-azure-lt">Total Stok</span></h4>
                                <small class="text-muted">Unit tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-yellow">
                                <i class="bi bi-exclamation-triangle" style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $lowStock }}</h3>
                                <h4><span class="badge bg-warning text-light">Stok Menipis</span></h4>
                                <small class="text-muted">Perlu perhatian</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="card border-0 h-100">
                            <div class="ribbon ribbon-top bg-red">
                                <i class="bi bi-x-circle" style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="card-body py-5 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">{{ $outOfStock }}</h3>
                                <h4><span class="badge bg-danger text-light">Stok Habis</span></h4>
                                <small class="text-muted">Perlu restock</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold text-dark">
                            <i class="bi bi-funnel me-2 text-secondary"></i>
                            Pencarian & Filter
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-search me-1 text-success"></i>
                                    Cari Produk
                                </label>
                                <input type="text" name="search" class="form-control" placeholder="Ketik nama produk..." value="{{ $search }}">
                                <small class="text-muted">Cari berdasarkan nama produk</small>
                            </div>
                            @if(auth()->user()->role === 'bos')
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-building me-1 text-primary"></i>
                                    Filter Gudang
                                </label>
                                <select name="gudang_id" class="form-select">
                                    <option value="">Semua Gudang</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ $filterGudang == $gudang->id ? 'selected' : '' }}>
                                            {{ $gudang->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih gudang tertentu</small>
                            </div>
                            @endif
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-tag me-1 text-warning"></i>
                                    Filter Kategori
                                </label>
                                <select name="kategori_id" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ $filterKategori == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih kategori tertentu</small>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <span class="me-2" style="display: inline-block; width: 12px; height: 12px; background: white; border-radius: 50%; position: relative;">
                                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 6px; height: 2px; background: #198754; border-radius: 1px; transform: translate(-50%, -50%) rotate(45deg);"></div>
                                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 8px; height: 2px; background: #198754; border-radius: 1px; transform: translate(-50%, -50%) rotate(-45deg);"></div>
                                    </span>
                                    Terapkan Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Stok Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark">Daftar Stok Produk</h5>
                            <div class="d-flex gap-2">
                                <button class="btn btn-success btn-sm d-flex align-items-center" onclick="exportToExcel()" style="border-radius: 8px; padding: 8px 16px; font-weight: 500; box-shadow: 0 2px 4px rgba(25, 135, 84, 0.2); transition: all 0.2s ease;">
                                    <i class="bi bi-file-earmark-excel me-2"></i>
                                    Export Excel
                                </button>
                                <button class="btn btn-primary btn-sm d-flex align-items-center" onclick="printTable()" style="border-radius: 8px; padding: 8px 16px; font-weight: 500; box-shadow: 0 2px 4px rgba(13, 110, 253, 0.2); transition: all 0.2s ease;">
                                    <i class="bi bi-printer me-2"></i>
                                    Print
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="stokTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center px-4 py-3">No</th>
                                        <th class="border-0 px-4 py-3">Produk</th>
                                        <th class="border-0 px-4 py-3">Kategori</th>
                                        <th class="border-0 px-4 py-3">Kemasan</th>
                                        @if(auth()->user()->role === 'bos')
                                        <th class="border-0 px-4 py-3">Gudang</th>
                                        @endif
                                        <th class="border-0 text-center px-4 py-3">Stok</th>
                                        <th class="border-0 text-center px-4 py-3">Status</th>
                                        <th class="border-0 text-center px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stokGudangs as $index => $stok)
                                    <tr>
                                        <td class="text-center text-muted fw-semibold px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary text-light bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center p-2" style="width:45px;height:45px;">
                                                    <i class="bi bi-box text-light" style="font-size: 1.2rem;"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $stok->produk->nama ?? 'N/A' }}</div>
                                                    @if($stok->produk->harga_jual)
                                                        <small class="text-success d-flex align-items-center">
                                                            <i class="bi bi-check-circle me-1" style="font-size: 0.9rem;"></i>
                                                            Rp {{ number_format($stok->produk->harga_jual, 0, ',', '.') }}
                                                        </small>
                                                    @else
                                                        <small class="text-warning d-flex align-items-center">
                                                            <i class="bi bi-exclamation-circle me-1" style="font-size: 0.9rem;"></i>
                                                            Belum ada harga jual
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($stok->produk->kategori)
                                                <span class="badge bg-info text-light px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-tag me-1" style="font-size: 0.9rem;"></i>
                                                    {{ $stok->produk->kategori->nama }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-question-circle me-1" style="font-size: 0.9rem;"></i>
                                                    Tidak ada kategori
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($stok->produk->isi_per_kemasan && $stok->produk->satuan)
                                                <span class="badge bg-light text-dark px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-box me-1" style="font-size: 0.9rem;"></i>
                                                    {{ $stok->produk->isi_per_kemasan }} {{ $stok->produk->satuan }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        @if(auth()->user()->role === 'bos')
                                        <td class="px-4 py-3">
                                            @if($stok->gudang)
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="bg-secondary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center p-1" style="width:32px;height:32px;">
                                                        <i class="bi bi-building text-light" style="font-size: 1rem;"></i>
                                                    </div>
                                                    <span class="badge bg-secondary text-light px-3 py-2">{{ $stok->gudang->nama }}</span>
                                                </div>
                                            @else
                                                <span class="badge bg-danger px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-exclamation-triangle me-1" style="font-size: 0.9rem;"></i>
                                                    Gudang tidak ditemukan
                                                </span>
                                            @endif
                                        </td>
                                        @endif
                                        <td class="text-center px-4 py-3">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="fw-bold fs-4 
                                                        @if($stok->jumlah == 0) text-light
                                                        @elseif($stok->jumlah < 10) text-light
                                                        @else text-success @endif">
                                                        {{ $stok->jumlah }}
                                                    </span>
                                                    <small class="text-muted">unit</small>
                                                </div>
                                                @if($stok->jumlah > 0)
                                                    <div class="progress" style="width: 60px; height: 6px;">
                                                        <div class="progress-bar 
                                                            @if($stok->jumlah < 10) bg-warning
                                                            @else bg-success @endif" 
                                                            style="width: {{ min(100, ($stok->jumlah / 100) * 100) }}%">
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center px-4 py-3">
                                            @if($stok->jumlah == 0)
                                                <span class="badge bg-danger px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-x-circle me-1" style="font-size: 0.9rem;"></i>
                                                    Stok Habis
                                                </span>
                                                <div class="mt-1">
                                                    <small class="text-danger">Perlu restock segera!</small>
                                                </div>
                                            @elseif($stok->jumlah < 10)
                                                <span class="badge bg-warning px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-exclamation-triangle me-1" style="font-size: 0.9rem;"></i>
                                                    Stok Menipis
                                                </span>
                                                <div class="mt-1">
                                                    <small class="text-warning">Perlu perhatian</small>
                                                </div>
                                            @else
                                                <span class="badge bg-success text-light px-3 py-2 d-flex align-items-center">
                                                    <i class="bi bi-check-circle me-1" style="font-size: 0.9rem;"></i>
                                                    Stok Aman
                                                </span>
                                                <div class="mt-1">
                                                    <small class="text-success">Stok mencukupi</small>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center px-4 py-3">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-outline-primary btn-sm d-flex align-items-center" title="Detail Stok" onclick="showDetail({{ $stok->id }})" style="border-radius: 6px; padding: 6px 12px; font-weight: 500;">
                                                    <i class="bi bi-eye me-1" style="font-size: 0.9rem;"></i>
                                                    Detail
                                                </button>
                                                <button class="btn btn-outline-success btn-sm d-flex align-items-center" title="Tambah Stok" onclick="addStock({{ $stok->id }})" style="border-radius: 6px; padding: 6px 12px; font-weight: 500;">
                                                    <i class="bi bi-plus-circle me-1" style="font-size: 0.9rem;"></i>
                                                    Tambah
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'bos' ? '8' : '7' }}" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox d-block mb-3 mx-auto text-muted" style="font-size: 4rem;"></i>
                                                <h5>Tidak ada data stok</h5>
                                                <p>Belum ada produk yang tersimpan di gudang</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Chart Section (Admin Only) -->
                @if(auth()->user()->role === 'bos' && $chartData)
                <div class="row g-4 mt-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold text-dark">Distribusi Stok per Gudang</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="gudangChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold text-dark">Top 5 Produk Terbanyak</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column gap-3">
                                    @foreach($stokGudangs->take(5) as $index => $stok)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center p-2" style="width:38px;height:38px;">
                                                <span class="fw-bold text-light fs-6">{{ $index + 1 }}</span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-light">{{ $stok->produk->nama ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $stok->gudang->nama ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-success">{{ $stok->jumlah }} unit</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

<!-- Modal Detail Stok -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="detailModalLabel">Detail Stok Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="detailModalBody">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Stok -->
<div class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="addStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="addStockModalLabel">Tambah Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addStockForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Tambahan</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                        <small class="text-muted">Masukkan jumlah stok yang akan ditambahkan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan stok..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold">Tambah Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart initialization (Admin only)
@if(auth()->user()->role === 'bos' && $chartData)
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('gudangChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData->pluck('nama_gudang')) !!},
            datasets: [{
                data: {!! json_encode($chartData->pluck('total_stok')) !!},
                backgroundColor: [
                    '#28a745',
                    '#17a2b8',
                    '#ffc107',
                    '#dc3545',
                    '#6f42c1'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
@endif

// Functions
function showDetail(stokId) {
    // TODO: Implement detail view
    Swal.fire({
        title: 'Detail Stok',
        text: 'Fitur detail stok akan segera tersedia!',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#0d6efd'
    });
}

function addStock(stokId) {
    // TODO: Implement add stock
    Swal.fire({
        title: 'Tambah Stok',
        text: 'Fitur tambah stok akan segera tersedia!',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#28a745'
    });
}

function exportToExcel() {
    // TODO: Implement Excel export
    Swal.fire({
        title: 'Export Excel',
        text: 'Fitur export Excel akan segera tersedia!',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#28a745'
    });
}

function printTable() {
    window.print();
}

// Auto refresh every 30 seconds
setInterval(function() {
    // TODO: Implement auto refresh
}, 30000);
</script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        toast: true,
        position: 'top-end',
        background: '#d4edda',
        color: '#155724',
        iconColor: '#28a745'
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        toast: true,
        position: 'top-end',
        background: '#f8d7da',
        color: '#721c24',
        iconColor: '#dc3545'
    });
});
</script>
@endif



@endsection
