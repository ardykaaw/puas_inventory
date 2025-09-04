@extends('layouts.main')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 p-0">
            @include('components.sidebar')
        </div>
        <div class="col-md-10 col-12 p-0">
            <main class="main-content modern-bg p-4" style="min-height: 100vh;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-primary fw-bold mb-0">Manajemen Kategori</h1>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary bg-opacity-25 text-primary px-3 py-2 rounded-pill">
                            <i class="bi bi-tags me-1"></i>Total: 8 Kategori
                        </span>
                    </div>
                </div>

                <!-- Search & Add Section -->
                <div class="card card-glass border-0 shadow-lg rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <form method="GET" class="d-flex gap-2">
                                    <div class="input-group">
                                        <span class="input-group-text bg-primary bg-opacity-25 border-0">
                                            <i class="bi bi-search text-primary"></i>
                                        </span>
                                        <input type="text" name="q" class="form-control border-0" placeholder="Cari kategori..." style="min-width:180px;">
                                    </div>
                                    <button class="btn btn-primary rounded-pill px-4" type="submit">
                                        <i class="bi bi-search me-1"></i>Cari
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button class="btn btn-primary btn-lg rounded-pill px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Kategori
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Categories Table -->
                <div class="card card-glass border-0 shadow-lg rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 kategori-table">
                                <thead class="table-primary sticky-top">
                                    <tr>
                                        <th class="border-0 text-center" style="min-width:60px; padding: 1.5rem 1rem;">
                                            <span class="fw-bold text-primary">No</span>
                                        </th>
                                        <th class="border-0" style="padding: 1.5rem 1rem;">
                                            <span class="fw-bold text-primary">Nama Kategori</span>
                                        </th>
                                        <th class="border-0" style="padding: 1.5rem 1rem;">
                                            <span class="fw-bold text-primary">Jumlah Produk</span>
                                        </th>
                                        <th class="border-0 text-center" style="padding: 1.5rem 1rem;">
                                            <span class="fw-bold text-primary">Aksi</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for($i=1;$i<=8;$i++)
                                    <tr class="kategori-row">
                                        <td class="text-center text-muted fw-semibold" style="padding: 1.5rem 1rem;">{{ $i }}</td>
                                        <td style="padding: 1.5rem 1rem;">
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="bg-primary bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                                    <i class="bi bi-tags text-primary"></i>
                                                </span>
                                                <div>
                                                    <div class="fw-semibold text-primary fs-6">Kategori {{ $i }}</div>
                                                    <small class="text-muted">Dibuat {{ rand(1, 30) }} hari yang lalu</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="padding: 1.5rem 1rem;">
                                            <span class="badge bg-primary bg-opacity-25 text-primary rounded-pill px-3 py-2">
                                                {{ rand(10, 150) }} Produk
                                            </span>
                                        </td>
                                        <td class="text-center" style="padding: 1.5rem 1rem;">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-outline-primary btn-sm rounded-pill" title="Edit" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm rounded-pill" title="Hapus" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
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

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="tambahKategoriModal" tabindex="-1" aria-labelledby="tambahKategoriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary bg-opacity-10">
                <h5 class="modal-title text-primary fw-bold" id="tambahKategoriModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Kategori Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label for="namaKategori" class="form-label fw-semibold text-primary">Nama Kategori</label>
                        <input type="text" class="form-control form-control-lg border-0 bg-light rounded-3" id="namaKategori" placeholder="Masukkan nama kategori">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsiKategori" class="form-label fw-semibold text-primary">Deskripsi (Opsional)</label>
                        <textarea class="form-control border-0 bg-light rounded-3" id="deskripsiKategori" rows="3" placeholder="Deskripsi kategori..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Kategori</button>
            </div>
        </div>
    </div>
</div>

<style>
.modern-bg {
    background: linear-gradient(135deg, #e9f7ef 0%, #fff 100%);
    border-radius: 1.5rem;
}
.card-glass {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(6px);
    box-shadow: 0 8px 32px 0 rgba(34,139,34,0.10);
    border: 1px solid rgba(34,139,34,0.07);
    transition: all 0.3s ease;
}
.card-glass:hover {
    box-shadow: 0 16px 48px 0 rgba(34,139,34,0.18);
    transform: translateY(-2px);
}
.kategori-table {
    border-collapse: separate;
    border-spacing: 0;
}
.kategori-row {
    transition: all 0.3s ease;
}
.kategori-row:hover {
    background: rgba(13, 110, 253, 0.05) !important;
    transform: scale(1.01);
}
.table-primary {
    background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%) !important;
}
.btn {
    transition: all 0.3s ease;
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.input-group-text {
    transition: all 0.3s ease;
}
.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    border-color: #0d6efd;
}
.modal-content {
    border: none;
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
}
@media (max-width: 991px) {
    .main-content { margin-left: 0; }
}
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection
