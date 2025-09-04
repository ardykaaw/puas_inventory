@extends('layouts.main')

@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="mb-1 text-success fw-bold">Manajemen Produk</h1>
                        <p class="text-muted mb-0">Kelola master produk dan harga</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-success" id="btnRefresh">
                            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                        </button>
                    </div>
                </div>

                <!-- Alert untuk produk tanpa harga -->
                <div class="alert alert-warning border-0 shadow-sm" id="alertProdukTanpaHarga" style="display: none;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h6 class="alert-heading fw-bold mb-1">Produk Belum Memiliki Harga!</h6>
                            <p class="mb-0">Beberapa produk belum memiliki harga modal dan harga jual. Produk tanpa harga jual tidak dapat dijual oleh karyawan.</p>
                        </div>
                    </div>
                </div>

                <!-- Filter dan Search -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Gudang</label>
                                <select class="form-select" id="filterGudang">
                                    <option value="">Semua Gudang</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}">{{ $gudang->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select class="form-select" id="filterKategori">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold">Status Harga</label>
                                <select class="form-select" id="filterStatusHarga">
                                    <option value="">Semua Status</option>
                                    <option value="lengkap">Harga Lengkap</option>
                                    <option value="belum_lengkap">Belum Lengkap</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Cari Produk</label>
                                <input type="text" class="form-control" id="searchProduk" placeholder="Nama produk...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-success w-100" id="btnFilter">
                                    <i class="bi bi-search me-2"></i>Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Produk -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0 fw-bold text-success">Daftar Produk</h5>
                                <small class="text-muted">Kelola master produk dan harga</small>
                            </div>
                            <div class="d-flex gap-3">
                                <span class="badge bg-primary text-light px-3 py-2 rounded-pill">
                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                                    </svg>
                                    Total: <span id="totalProduk">0</span> Produk
                                </span>
                                <span class="badge bg-success text-light px-3 py-2 rounded-pill">
                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    <span id="stokLabel">Total Stok</span>: <span id="totalStok">0</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="tabelProduk">
                                <thead class="table-success">
                                    <tr>
                                        <th class="border-0" style="width: 50px;">No</th>
                                        <th class="border-0">Nama Produk</th>
                                        <th class="border-0">Kategori</th>
                                        <th class="border-0">Kemasan</th>
                                        <th class="border-0 text-center">Stok</th>
                                        <th class="border-0 text-center">Harga Modal</th>
                                        <th class="border-0 text-center">Harga Jual</th>
                                        <th class="border-0 text-center">Status</th>
                                        <th class="border-0 text-center" style="width: 150px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyProduk">
                                    <!-- Data akan diisi via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Harga -->
                <div class="modal fade" id="modalEditHarga" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header border-0 bg-success text-white">
                                <h5 class="modal-title fw-bold">
                                    <i class="bi bi-currency-dollar me-2"></i>Edit Harga Produk
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form id="formEditHarga">
                                <div class="modal-body">
                                    <input type="hidden" id="produkId" name="produk_id">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nama Produk</label>
                                        <input type="text" class="form-control" id="namaProduk" readonly>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Harga Modal <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" class="form-control" id="hargaModal" name="harga_modal" min="0" step="100" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" class="form-control" id="hargaJual" name="harga_jual" min="0" step="100" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info border-0 mt-3">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <small>Harga jual harus lebih besar dari harga modal untuk mendapatkan profit.</small>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-2"></i>Simpan Harga
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<style>
.modern-bg {
    background: linear-gradient(135deg, #f8fafc 0%, #e9f7ef 100%);
}

.card {
    border-radius: 15px;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.table th {
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
    font-size: 0.9rem;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5em 0.75em;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.form-control:focus, .form-select:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadProduk();
    
    // Event listeners
    document.getElementById('btnFilter').addEventListener('click', loadProduk);
    document.getElementById('btnRefresh').addEventListener('click', loadProduk);
    document.getElementById('formEditHarga').addEventListener('submit', handleEditHarga);
    
    // Filter gudang change event
    document.getElementById('filterGudang').addEventListener('change', loadProduk);
    
    // Search on enter
    document.getElementById('searchProduk').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') loadProduk();
    });
});

function loadProduk() {
    const gudang = document.getElementById('filterGudang').value;
    const kategori = document.getElementById('filterKategori').value;
    const statusHarga = document.getElementById('filterStatusHarga').value;
    const search = document.getElementById('searchProduk').value;
    
    // Simulasi loading
    document.getElementById('tbodyProduk').innerHTML = '<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-success" role="status"></div></td></tr>';
    
    // Fetch data dari controller
    fetch(`/dashboard/admin/produk/data?gudang=${gudang}&kategori=${kategori}&status_harga=${statusHarga}&search=${search}`)
        .then(response => response.json())
        .then(data => {
            renderProduk(data.produks);
            updateAlert(data.produks);
            updateStats(data.produks);
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('tbodyProduk').innerHTML = '<tr><td colspan="9" class="text-center py-4 text-danger">Gagal memuat data</td></tr>';
        });
}

function renderProduk(produks) {
    const tbody = document.getElementById('tbodyProduk');
    
    if (produks.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada produk ditemukan</td></tr>';
        return;
    }
    
    tbody.innerHTML = produks.map((produk, index) => `
        <tr>
            <td class="text-center text-muted fw-semibold">${index + 1}</td>
            <td>
                <div class="fw-semibold text-success">${produk.nama}</div>
                <small class="text-muted">${produk.kemasan || '-'}</small>
            </td>
            <td>
                <span class="badge bg-warning bg-opacity-25 text-light">${produk.kategori?.nama || '-'}</span>
            </td>
            <td>${produk.isi_per_kemasan || '-'}</td>
            <td class="text-center">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <span class="fw-bold text-primary">${getTotalStok(produk)}</span>
                    <small class="text-muted">unit</small>
                </div>
                ${getStokDetail(produk)}
            </td>
            <td class="text-center">
                ${produk.harga_modal ? `Rp ${formatNumber(produk.harga_modal)}` : '<span class="text-danger">-</span>'}
            </td>
            <td class="text-center">
                ${produk.harga_jual ? `Rp ${formatNumber(produk.harga_jual)}` : '<span class="text-danger">-</span>'}
            </td>
            <td class="text-center">
                ${getStatusBadge(produk)}
            </td>
            <td class="text-center">
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-outline-primary btn-sm rounded-circle" title="Edit Harga" onclick="editHarga(${produk.id}, '${produk.nama}', ${produk.harga_modal || 0}, ${produk.harga_jual || 0})" style="width: 32px; height: 32px;">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </button>
                    <button class="btn btn-outline-danger btn-sm rounded-circle" title="Hapus" onclick="deleteProduk(${produk.id}, '${produk.nama}')" style="width: 32px; height: 32px;">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                        </svg>
                    </button>
                    <button class="btn btn-outline-info btn-sm rounded-circle" title="Detail" onclick="viewDetail(${produk.id})" style="width: 32px; height:32px;">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function getStatusBadge(produk) {
    if (produk.harga_modal && produk.harga_jual) {
        return '<span class="badge bg-success bg-opacity-25 text-light">Lengkap</span>';
    } else if (produk.harga_modal || produk.harga_jual) {
        return '<span class="badge bg-warning bg-opacity-25 text-light">Sebagian</span>';
    } else {
        return '<span class="badge bg-danger bg-opacity-25 text-light">Belum Ada</span>';
    }
}

function updateAlert(produks) {
    const alert = document.getElementById('alertProdukTanpaHarga');
    const produkTanpaHarga = produks.filter(p => !p.harga_modal || !p.harga_jual);
    
    if (produkTanpaHarga.length > 0) {
        alert.style.display = 'block';
        alert.querySelector('p').textContent = `Ada ${produkTanpaHarga.length} produk yang belum memiliki harga lengkap. Produk tanpa harga jual tidak dapat dijual oleh karyawan.`;
    } else {
        alert.style.display = 'none';
    }
}

function updateStats(produks) {
    document.getElementById('totalProduk').textContent = produks.length;
    
    // Hitung stok berdasarkan gudang yang dipilih
    const selectedGudang = document.getElementById('filterGudang').value;
    let totalStok = 0;
    let stokLabel = 'Total Stok';
    
    if (selectedGudang) {
        // Jika ada gudang yang dipilih, hitung stok hanya untuk gudang tersebut
        const gudangSelect = document.getElementById('filterGudang');
        const selectedOption = gudangSelect.options[gudangSelect.selectedIndex];
        const gudangNama = selectedOption.text;
        
        totalStok = produks.reduce((total, produk) => {
            const stokGudang = produk.stok_gudangs?.find(stok => stok.gudang_id == selectedGudang);
            return total + (stokGudang?.jumlah || 0);
        }, 0);
        
        stokLabel = `Stok ${gudangNama}`;
    } else {
        // Jika tidak ada gudang yang dipilih, hitung total stok dari semua gudang
        totalStok = produks.reduce((total, produk) => {
            return total + getTotalStok(produk);
        }, 0);
        
        stokLabel = 'Total Stok';
    }
    
    document.getElementById('totalStok').textContent = totalStok;
    document.getElementById('stokLabel').textContent = stokLabel;
}

function getTotalStok(produk) {
    const selectedGudang = document.getElementById('filterGudang').value;
    
    if (selectedGudang && produk.stok_gudangs && produk.stok_gudangs.length > 0) {
        // Jika ada gudang yang dipilih, ambil stok hanya dari gudang tersebut
        const stokGudang = produk.stok_gudangs.find(stok => stok.gudang_id == selectedGudang);
        return stokGudang ? (stokGudang.jumlah || 0) : 0;
    } else if (!selectedGudang && produk.stok_gudangs && produk.stok_gudangs.length > 0) {
        // Jika tidak ada gudang yang dipilih, tampilkan total dari semua gudang
        return produk.stok_gudangs.reduce((total, stok) => total + (stok.jumlah || 0), 0);
    }
    
    return 0;
}

function getStokDetail(produk) {
    const selectedGudang = document.getElementById('filterGudang').value;
    
    if (selectedGudang && produk.stok_gudangs && produk.stok_gudangs.length > 0) {
        // Jika ada gudang yang dipilih, tampilkan stok hanya dari gudang tersebut
        const stokGudang = produk.stok_gudangs.find(stok => stok.gudang_id == selectedGudang);
        if (stokGudang) {
            const gudangNama = stokGudang.gudang ? stokGudang.gudang.nama : 'Unknown';
            return `<small class="text-muted">${gudangNama}</small>`;
        }
        return '<small class="text-muted">Tidak ada stok di gudang ini</small>';
    } else if (!selectedGudang && produk.stok_gudangs && produk.stok_gudangs.length > 0) {
        // Jika tidak ada gudang yang dipilih, tampilkan semua gudang
        const stokDetails = produk.stok_gudangs.map(stok => {
            const gudangNama = stok.gudang ? stok.gudang.nama : 'Unknown';
            return `<small class="text-muted d-block">${gudangNama}: ${stok.jumlah || 0}</small>`;
        }).join('');
        return stokDetails;
    }
    
    return '<small class="text-muted">Tidak ada stok</small>';
}

function editHarga(id, nama, hargaModal, hargaJual) {
    document.getElementById('produkId').value = id;
    document.getElementById('namaProduk').value = nama;
    document.getElementById('hargaModal').value = hargaModal;
    document.getElementById('hargaJual').value = hargaJual;
    
    const modal = new bootstrap.Modal(document.getElementById('modalEditHarga'));
    modal.show();
}

function deleteProduk(id, nama) {
    Swal.fire({
        title: 'Hapus Produk?',
        text: `Apakah Anda yakin ingin menghapus produk "${nama}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/dashboard/admin/produk/${id}`, {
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
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    loadProduk(); // Refresh data
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat menghapus produk'
                });
            });
        }
    });
}

function handleEditHarga(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const produkId = formData.get('produk_id');
    
    // Validasi harga
    const hargaModal = parseFloat(formData.get('harga_modal'));
    const hargaJual = parseFloat(formData.get('harga_jual'));
    
    if (hargaJual <= hargaModal) {
        Swal.fire({
            icon: 'error',
            title: 'Harga Tidak Valid',
            text: 'Harga jual harus lebih besar dari harga modal!'
        });
        return;
    }
    
    // Kirim ke controller
    fetch(`/dashboard/admin/produk/${produkId}/harga`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            harga_modal: hargaModal,
            harga_jual: hargaJual
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            
            // Tutup modal dan refresh data
            bootstrap.Modal.getInstance(document.getElementById('modalEditHarga')).hide();
            loadProduk();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat menyimpan data'
        });
    });
}

function viewDetail(id) {
    // Implementasi view detail produk
    Swal.fire({
        title: 'Detail Produk',
        text: 'Fitur ini akan segera tersedia',
        icon: 'info'
    });
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endsection 