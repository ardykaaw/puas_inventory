@extends('layouts.main')

@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-dark fw-bold mb-0">Manajemen Gudang</h1>
                    <div class="d-flex gap-3">
                        <span class="badge bg-primary text-light px-3 py-2 rounded-pill">
                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                <path d="M3 9.5V21h18V9.5L12 3Z"/><path d="M9 22V12h6v10"/>
                            </svg>
                            Total: {{ $gudangs->count() }} Gudang
                        </span>
                        <span class="badge bg-success text-light px-3 py-2 rounded-pill">
                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            Total Produk: {{ $gudangs->sum('produks_count') }}
                        </span>
                        <span class="badge bg-info text-light px-3 py-2 rounded-pill">
                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            Total Karyawan: {{ $gudangs->sum('karyawan_count') }}
                        </span>
                    </div>
                </div>

                <!-- Search & Add Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-6">
                                <div class="position-relative">
                                    <input type="text" id="searchGudang" class="form-control ps-5" placeholder="Cari nama/lokasi..." style="border-radius: 25px; height: 45px;">
                                    <svg width="18" height="18" fill="currentColor" class="position-absolute text-muted" style="left: 18px; top: 50%; transform: translateY(-50%);" viewBox="0 0 24 24">
                                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button class="btn btn-primary px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#tambahGudangModal">
                                    <svg width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                                    </svg>
                                    Tambah Gudang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Warehouse Cards -->
                <div class="row g-4 mb-4">
                    @foreach($gudangs as $gudang)
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                                        <svg width="20" height="20" fill="currentColor" class="text-light" viewBox="0 0 24 24">
                                            <path d="M3 9.5V21h18V9.5L12 3Z"/><path d="M9 22V12h6v10"/>
                                        </svg>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 32px; height: 32px;">
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                                            </svg>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                            <li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick="editGudang({{ $gudang->id }})">
                                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                                </svg>
                                                Edit
                                            </a></li>
                                            <li><a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="#" onclick="deleteGudang({{ $gudang->id }})">
                                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                                </svg>
                                                Hapus
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">{{ $gudang->nama }}</h5>
                                <p class="text-muted mb-3">{{ $gudang->lokasi }}</p>
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <div class="bg-light rounded p-3 text-center">
                                            <div class="fw-bold text-success fs-5">{{ $gudang->produks_count ?? 0 }}</div>
                                            <small class="text-muted">Jenis Produk</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="bg-light rounded p-3 text-center">
                                            <div class="fw-bold text-primary fs-5">{{ $gudang->total_stok ?? 0 }}</div>
                                            <small class="text-muted">Total Stok</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="bg-light rounded p-3 text-center">
                                            <div class="fw-bold text-info fs-5">{{ $gudang->karyawan_count ?? 0 }}</div>
                                            <small class="text-muted">Karyawan</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary btn-sm flex-fill" onclick="viewGudang({{ $gudang->id }})">
                                        <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                        </svg>
                                        Detail
                                    </button>
                                    <button class="btn btn-outline-success btn-sm flex-fill">
                                        <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/>
                                            <path d="M7 12h2v5H7zm4-3h2v8h-2zm4-3h2v11h-2z"/>
                                        </svg>
                                        Stok
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Warehouse Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="gudangTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center px-4 py-3">No</th>
                                        <th class="border-0 px-4 py-3">Nama Gudang</th>
                                        <th class="border-0 px-4 py-3">Lokasi</th>
                                        <th class="border-0 px-4 py-3">Kapasitas</th>
                                        <th class="border-0 px-4 py-3">Statistik</th>
                                        <th class="border-0 text-center px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($gudangs as $index => $gudang)
                                    <tr class="border-bottom">
                                        <td class="text-center text-muted fw-semibold px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                                    <svg width="18" height="18" fill="currentColor" class="text-light" viewBox="0 0 24 24">
                                                        <path d="M3 9.5V21h18V9.5L12 3Z"/><path d="M9 22V12h6v10"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $gudang->nama }}</div>
                                                    <small class="text-muted">ID: GW-{{ str_pad($gudang->id, 3, '0', STR_PAD_LEFT) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div>
                                                <div class="fw-semibold">{{ $gudang->lokasi }}</div>
                                                @if($gudang->deskripsi)
                                                    <small class="text-muted">{{ $gudang->deskripsi }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($gudang->kapasitas)
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-fill" style="height: 6px;">
                                                        <div class="progress-bar bg-success" style="width: {{ $gudang->persentase_kapasitas ?? 0 }}%"></div>
                                                    </div>
                                                    <small class="text-muted fw-semibold">{{ number_format($gudang->persentase_kapasitas ?? 0, 1) }}%</small>
                                                </div>
                                                <small class="text-muted">{{ $gudang->produks_count ?? 0 }} / {{ $gudang->kapasitas }} produk</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="row g-1">
                                                <div class="col-6">
                                                    <div class="bg-light rounded p-2 text-center">
                                                        <div class="fw-bold text-success fs-6">{{ $gudang->total_stok ?? 0 }}</div>
                                                        <small class="text-muted">Stok</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="bg-light rounded p-2 text-center">
                                                        <div class="fw-bold text-info fs-6">{{ $gudang->karyawan_count ?? 0 }}</div>
                                                        <small class="text-muted">Karyawan</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center px-4 py-3">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-outline-primary btn-sm rounded-circle" title="Edit" onclick="editGudang({{ $gudang->id }})" style="width: 32px; height: 32px;">
                                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                                    </svg>
                                                </button>
                                                <button class="btn btn-outline-danger btn-sm rounded-circle" title="Hapus" onclick="deleteGudang({{ $gudang->id }})" style="width: 32px; height: 32px;">
                                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<!-- Modal Tambah Gudang -->
<div class="modal fade" id="tambahGudangModal" tabindex="-1" aria-labelledby="tambahGudangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="tambahGudangModalLabel">
                    <svg width="18" height="18" fill="currentColor" class="me-2 text-primary" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                    </svg>
                    Tambah Gudang Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahGudangForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Gudang</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="lokasi" class="form-label fw-semibold">Lokasi</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                    </div>
                    <div class="mb-3">
                        <label for="kapasitas" class="form-label fw-semibold">Kapasitas Maksimal</label>
                        <input type="number" class="form-control" id="kapasitas" name="kapasitas" placeholder="Masukkan kapasitas">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi gudang..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan Gudang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Gudang -->
<div class="modal fade" id="editGudangModal" tabindex="-1" aria-labelledby="editGudangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="editGudangModalLabel">
                    <svg width="18" height="18" fill="currentColor" class="me-2 text-primary" viewBox="0 0 24 24">
                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                    </svg>
                    Edit Gudang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editGudangForm">
                <input type="hidden" id="edit_gudang_id" name="gudang_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label fw-semibold">Nama Gudang</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_lokasi" class="form-label fw-semibold">Lokasi</label>
                        <input type="text" class="form-control" id="edit_lokasi" name="lokasi" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_kapasitas" class="form-label fw-semibold">Kapasitas Maksimal</label>
                        <input type="number" class="form-control" id="edit_kapasitas" name="kapasitas" placeholder="Masukkan kapasitas">
                    </div>
                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label fw-semibold">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi gudang..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Update Gudang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// SweetAlert2 Global Configuration
Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

// Search functionality
document.getElementById('searchGudang').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const table = document.getElementById('gudangTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    let visibleCount = 0;
    
    for (let row of rows) {
        const nama = row.cells[1].textContent.toLowerCase();
        const lokasi = row.cells[2].textContent.toLowerCase();
        if (nama.includes(searchTerm) || lokasi.includes(searchTerm)) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    }
    
    // Show search result notification
    if (searchTerm.length > 0) {
        const totalRows = rows.length;
        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        
        toast.fire({
            icon: 'info',
            title: `Ditemukan ${visibleCount} dari ${totalRows} gudang`
        });
    }
});

// Add gudang form submission
document.getElementById('tambahGudangForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
    submitBtn.disabled = true;
    
    fetch('/dashboard/gudang', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Success alert
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#d4edda',
                color: '#155724',
                iconColor: '#28a745'
            }).then(() => {
                location.reload();
            });
        } else {
            // Error alert
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#dc3545'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Sistem',
            text: 'Terjadi kesalahan saat menambahkan gudang. Silakan coba lagi.',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Edit gudang
function editGudang(gudangId) {
    fetch(`/dashboard/gudang/${gudangId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const gudang = data.data;
            document.getElementById('edit_gudang_id').value = gudang.id;
            document.getElementById('edit_nama').value = gudang.nama;
            document.getElementById('edit_lokasi').value = gudang.lokasi;
            document.getElementById('edit_kapasitas').value = gudang.kapasitas || '';
            document.getElementById('edit_deskripsi').value = gudang.deskripsi || '';
            
            const editModal = new bootstrap.Modal(document.getElementById('editGudangModal'));
            editModal.show();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengambil data gudang');
    });
}

// Edit gudang form submission
document.getElementById('editGudangForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const gudangId = document.getElementById('edit_gudang_id').value;
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Mengupdate...';
    submitBtn.disabled = true;
    
    fetch(`/dashboard/gudang/${gudangId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Success alert
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#d4edda',
                color: '#155724',
                iconColor: '#28a745'
            }).then(() => {
                location.reload();
            });
        } else {
            // Error alert
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#dc3545'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Sistem',
            text: 'Terjadi kesalahan saat mengupdate gudang. Silakan coba lagi.',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Delete gudang
function deleteGudang(gudangId) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus gudang ini? Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch(`/dashboard/gudang/${gudangId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dihapus!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menghapus!',
                        text: data.message,
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#dc3545'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: 'Terjadi kesalahan saat menghapus gudang. Silakan coba lagi.',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#dc3545'
                });
            });
        }
    });
}

// View gudang detail
function viewGudang(gudangId) {
    fetch(`/dashboard/gudang/${gudangId}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const gudang = data.data;
            Swal.fire({
                title: `Detail Gudang: ${gudang.nama}`,
                html: `
                    <div class="text-start">
                        <div class="mb-3">
                            <strong>Nama:</strong> ${gudang.nama}
                        </div>
                        <div class="mb-3">
                            <strong>Lokasi:</strong> ${gudang.lokasi}
                        </div>
                        <div class="mb-3">
                            <strong>Kapasitas:</strong> ${gudang.kapasitas || 'Tidak ditentukan'}
                        </div>
                        <div class="mb-3">
                            <strong>Deskripsi:</strong> ${gudang.deskripsi || 'Tidak ada'}
                        </div>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#0d6efd',
                width: '500px'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan',
            text: 'Terjadi kesalahan saat mengambil detail gudang',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
    });
}
</script>

<style>
.card {
    transition: all 0.2s ease;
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
.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    border-color: #0d6efd;
}
.progress {
    background-color: #e9ecef;
}
.progress-bar {
    transition: width 0.3s ease;
}
.dropdown-menu {
    border: 1px solid #dee2e6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.dropdown-item:hover {
    background-color: #f8f9fa;
}
.table > :not(caption) > * > * {
    border-bottom: 1px solid #dee2e6;
}
.table-hover > tbody > tr:hover {
    background-color: #f8f9fa;
}
svg {
    display: inline-block;
    vertical-align: middle;
}
@media (max-width: 991px) {
    .main-content { margin-left: 0; }
}

/* SweetAlert2 Custom Styling */
.swal2-popup {
    border-radius: 15px !important;
    font-family: inherit !important;
}
.swal2-title {
    color: #2c3e50 !important;
    font-weight: 600 !important;
}
.swal2-html-container {
    color: #34495e !important;
}
.swal2-confirm {
    border-radius: 8px !important;
    font-weight: 500 !important;
    padding: 10px 24px !important;
}
.swal2-cancel {
    border-radius: 8px !important;
    font-weight: 500 !important;
    padding: 10px 24px !important;
}
.swal2-toast {
    border-radius: 10px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
}
</style>

@endsection
