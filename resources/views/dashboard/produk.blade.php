@extends('layouts.main')

@section('content')
    <div class="container-xl mt-4">
        <div class="card bg-green-lt border-0 rounded-3">
            <div class="card-body">
                                        <h1 class="mb-4 text-success fw-bold">Manajemen Produk - {{ $nama_gudang }}</h1>
                    
                    <ul class="nav nav-tabs nav-justified mb-4 produk-tab-anim" id="produkTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link @if (($tab ?? 'produk-master') === 'produk-master') active @endif" id="produk-master-tab"
                                data-bs-toggle="tab" data-bs-target="#produk-master" type="button" role="tab"
                                aria-controls="produk-master"
                                aria-selected="{{ ($tab ?? 'produk-master') === 'produk-master' ? 'true' : 'false' }}">
                                <i class="bi bi-box me-1"></i><span class="fw-bold">Daftar Produk</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link @if (($tab ?? '') === 'produk-masuk') active @endif" id="produk-masuk-tab"
                                data-bs-toggle="tab" data-bs-target="#produk-masuk" type="button" role="tab"
                                aria-controls="produk-masuk"
                                aria-selected="{{ ($tab ?? '') === 'produk-masuk' ? 'true' : 'false' }}">
                                <i class="bi bi-box-arrow-in-down me-1"></i><span class="fw-bold">Produk Masuk</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link @if (($tab ?? '') === 'produk-keluar') active @endif" id="produk-keluar-tab"
                                data-bs-toggle="tab" data-bs-target="#produk-keluar" type="button" role="tab"
                                aria-controls="produk-keluar"
                                aria-selected="{{ ($tab ?? '') === 'produk-keluar' ? 'true' : 'false' }}">
                                <i class="bi bi-box-arrow-up me-1"></i><span class="fw-bold">Produk Keluar</span>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="produkTabContent">
                        <!-- Tab Daftar Produk -->
                        <div class="tab-pane fade @if (($tab ?? 'produk-master') === 'produk-master') show active @endif" id="produk-master"
                            role="tabpanel" aria-labelledby="produk-master-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                    <input type="hidden" name="tab" value="produk-master">
                                    <select name="kategori" class="form-select" style="min-width:180px;">
                                        <option value="">Semua Kategori</option>
                                        @foreach ($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}"
                                                {{ ($filterKategori ?? '') == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-success" type="submit">Filter</button>
                                </form>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary rounded-3 fw-bold kategori-btn-tambah"><i
                                            class="bi bi-plus-circle me-2"></i>Tambah Kategori</button>
                                    <button class="btn btn-success rounded-3 fw-bold produk-btn-tambah"><i
                                            class="bi bi-plus-circle me-2"></i>Tambah Produk</button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table
                                    class="table table-hover table-borderless align-middle rounded-4 shadow-sm overflow-hidden produk-table w-100">
                                    <thead class="table-success sticky-top">
                                        <tr>
                                            <th style="min-width:40px" class="text-center">No</th>
                                            <th>Nama Produk</th>
                                            <th>Kategori</th>
                                            <th>Isi per Kemasan</th>
                                            <th class="text-center">Satuan</th>
                                            <th class="text-center">Stok</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($produks as $produk)
                                            <tr>
                                                <td class="text-center text-muted fw-semibold">{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-success">{{ $produk->nama }}</td>
                                                <td>
                                                    @if($produk->kategori)
                                                        <span class="badge bg-warning text-dark fw-semibold px-3 py-2">{{ $produk->kategori->nama }}</span>
                                                    @else
                                                        <span class="badge bg-secondary text-white fw-semibold px-3 py-2">Belum Ada Kategori</span>
                                                    @endif
                                                </td>
                                                <td>{{ $produk->isi_per_kemasan }}</td>
                                                <td class="text-center">{{ $produk->satuan }}</td>
                                                <td class="text-center">
                                                    @php
                                                        $stokGudang = $produk->stokGudangs
                                                            ->where('gudang_id', auth()->user()->gudang_id)
                                                            ->first();
                                                        $jumlahStok = $stokGudang ? $stokGudang->jumlah : 0;
                                                    @endphp
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        <span class="fw-bold text-primary">{{ $jumlahStok }}</span>
                                                        <small class="text-muted">unit</small>
                                                    </div>
                                                    <small
                                                        class="text-muted">{{ auth()->user()->gudang->nama ?? 'Gudang' }}</small>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-outline-primary me-1" title="Edit"
                                                        onclick="editProduk({{ $produk->id }})"><i
                                                            class="bi bi-pencil"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"
                                                        onclick="deleteProduk({{ $produk->id }}, '{{ $produk->nama }}')"><i
                                                            class="bi bi-trash"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Modal tambah produk -->
                            <div class="modal fade" id="modalTambahProduk" tabindex="-1"
                                aria-labelledby="modalTambahProdukLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow-lg border-0"
                                        style="background: linear-gradient(120deg, #f8fafc 60%, #e9f7ef 100%);">
                                        <form id="formTambahProduk" method="POST"
                                            action="{{ route('dashboard.produk.store') }}">
                                            @csrf
                                            <div class="modal-header border-0 pb-0"
                                                style="background: linear-gradient(90deg, #19875411 0%, #fff 100%);">
                                                <div class="d-flex align-items-center gap-3 w-100">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-25 rounded-circle"
                                                        style="width:40px;height:40px;">
                                                        <i class="bi bi-box text-success" style="font-size:1.5rem;"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="modal-title fw-bold text-success mb-0"
                                                            id="modalTambahProdukLabel">Tambah Produk</h5>
                                                        <small class="text-muted">Tambah produk baru ke master</small>
                                                    </div>
                                                    <button type="button" class="btn-close ms-auto"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                            </div>
                                            <div class="modal-body pt-3">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Produk</label>
                                                    <input type="text" name="nama" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kategori</label>
                                                    <select name="kategori_id" class="form-select" required>
                                                        <option value="">Pilih Kategori</option>
                                                        @foreach ($kategoris as $kategori)
                                                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Isi per Kemasan</label>
                                                    <input type="text" name="isi_per_kemasan" class="form-control"
                                                        required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Satuan</label>
                                                    <input type="number" name="satuan" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Stok Awal</label>
                                                    <input type="number" name="stok_awal" class="form-control"
                                                        min="0" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-3 pb-4">
                                                <button type="button" class="btn btn-secondary rounded-3 px-4"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit"
                                                    class="btn btn-success fw-bold px-4 shadow">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.querySelectorAll('.produk-btn-tambah').forEach(btn => {
                                        btn.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            var modal = new bootstrap.Modal(document.getElementById('modalTambahProduk'));
                                            modal.show();
                                        });
                                    });

                                    // SweetAlert untuk form tambah produk
                                    document.getElementById('formTambahProduk').addEventListener('submit', function(e) {
                                        const submitBtn = this.querySelector('button[type="submit"]');
                                        const originalText = submitBtn.innerHTML;

                                        submitBtn.innerHTML =
                                            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
                                        submitBtn.disabled = true;

                                        // Form akan di-submit secara normal, SweetAlert akan muncul dari session message
                                    });
                                });
                            </script>
                        </div>
                        <!-- Tab Produk Masuk -->
                        <div class="tab-pane fade @if (($tab ?? '') === 'produk-masuk') show active @endif" id="produk-masuk"
                            role="tabpanel" aria-labelledby="produk-masuk-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                    <input type="hidden" name="tab" value="produk-masuk">
                                    <select name="bulan" class="form-select" style="min-width:120px;">
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ sprintf('%02d', $i) }}"
                                                {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                                        @endfor
                                    </select>
                                    <select name="tahun" class="form-select" style="min-width:100px;">
                                        @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                                {{ $y }}</option>
                                        @endfor
                                    </select>
                                    <button class="btn btn-outline-success" type="submit">Filter</button>
                                </form>
                                <button class="btn btn-success rounded-3 fw-bold produk-btn-tambah-masuk"><i
                                        class="bi bi-plus-circle me-2"></i>Tambah Produk Masuk</button>
                            </div>
                            <div class="table-responsive">
                                <table
                                    class="table table-hover table-borderless align-middle rounded-4 shadow-sm overflow-hidden produk-table w-100">
                                    <thead class="table-success sticky-top">
                                        <tr>
                                            <th style="min-width:40px" class="text-center">No</th>
                                            <th>Nama Produk</th>
                                            <th>Kategori</th>
                                            <th>Isi per Kemasan</th>
                                            <th class="text-center">Satuan</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-center">Stok Sekarang</th>
                                            <th class="text-center">Tanggal Masuk</th>
                                            <th>Gudang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($produkMasuks as $masuk)
                                            <tr>
                                                <td class="text-center text-muted fw-semibold">{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-success">{{ $masuk->produk->nama ?? '-' }}
                                                </td>
                                                <td>
                                                    @if($masuk->produk && $masuk->produk->kategori)
                                                        <span class="badge bg-warning text-dark fw-semibold px-3 py-2">{{ $masuk->produk->kategori->nama }}</span>
                                                    @else
                                                        <span class="badge bg-secondary text-white fw-semibold px-3 py-2">-</span>
                                                    @endif
                                                </td>
                                                <td>{{ $masuk->produk->isi_per_kemasan ?? '-' }}</td>
                                                <td class="text-center">{{ $masuk->produk->satuan ?? '-' }}</td>
                                                <td class="text-center">{{ $masuk->jumlah }}</td>
                                                <td class="text-center">
                                                    @php
                                                        $stokSekarang = $masuk->produk->stokGudangs
                                                            ->where('gudang_id', $masuk->gudang_id)
                                                            ->first();
                                                        $jumlahStokSekarang = $stokSekarang ? $stokSekarang->jumlah : 0;
                                                    @endphp
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        <span
                                                            class="fw-bold text-success">{{ $jumlahStokSekarang }}</span>
                                                        <small class="text-muted">unit</small>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary text-white fw-semibold px-3 py-2">
                                                        {{ \Carbon\Carbon::parse($masuk->tanggal_masuk)->format('d/m/Y') }}
                                                    </span>
                                                </td>
                                                <td>{{ $masuk->gudang->nama ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Modal tambah produk masuk -->
                            <div class="modal fade" id="modalTambahProdukMasuk" tabindex="-1"
                                aria-labelledby="modalTambahProdukMasukLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow-lg border-0"
                                        style="background: linear-gradient(120deg, #f8fafc 60%, #e9f7ef 100%);">
                                        <form id="formTambahProdukMasuk" method="POST"
                                            action="{{ route('dashboard.produkmasuk.store') }}">
                                            @csrf
                                            <div class="modal-header border-0 pb-0"
                                                style="background: linear-gradient(90deg, #19875411 0%, #fff 100%);">
                                                <div class="d-flex align-items-center gap-3 w-100">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-25 rounded-circle"
                                                        style="width:40px;height:40px;">
                                                        <i class="bi bi-box-arrow-in-down text-success"
                                                            style="font-size:1.5rem;"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="modal-title fw-bold text-success mb-0"
                                                            id="modalTambahProdukMasukLabel">Tambah Produk Masuk</h5>
                                                        <small class="text-muted">Catat produk masuk ke gudang</small>
                                                    </div>
                                                    <button type="button" class="btn-close ms-auto"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                            </div>
                                            <div class="modal-body pt-3">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Produk</label>
                                                    <select name="produk_id" class="form-select" required>
                                                        <option value="">Pilih Produk</option>
                                                        @foreach ($produks as $produk)
                                                            <option value="{{ $produk->id }}">{{ $produk->nama }}
                                                                ({{ $produk->isi_per_kemasan }} {{ $produk->satuan }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Jumlah</label>
                                                    <input type="number" name="jumlah" class="form-control"
                                                        min="1" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Tanggal Masuk</label>
                                                    <input type="date" name="tanggal_masuk" class="form-control"
                                                        value="{{ date('Y-m-d') }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-3 pb-4">
                                                <button type="button" class="btn btn-secondary rounded-3 px-4"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit"
                                                    class="btn btn-success fw-bold px-4 shadow">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.querySelectorAll('.produk-btn-tambah-masuk').forEach(btn => {
                                        btn.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            var modal = new bootstrap.Modal(document.getElementById(
                                                'modalTambahProdukMasuk'));
                                            modal.show();
                                        });
                                    });

                                    // SweetAlert untuk form produk masuk
                                    document.getElementById('formTambahProdukMasuk').addEventListener('submit', function(e) {
                                        const submitBtn = this.querySelector('button[type="submit"]');
                                        const originalText = submitBtn.innerHTML;

                                        submitBtn.innerHTML =
                                            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
                                        submitBtn.disabled = true;

                                        // Form akan di-submit secara normal, SweetAlert akan muncul dari session message
                                    });
                                });
                            </script>
                        </div>
                        <!-- Tab Produk Keluar -->
                        <div class="tab-pane fade @if (($tab ?? '') === 'produk-keluar') show active @endif" id="produk-keluar"
                            role="tabpanel" aria-labelledby="produk-keluar-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                <form method="GET" class="d-flex align-items-center gap-2 flex-wrap">
                                    <input type="hidden" name="tab" value="produk-keluar">
                                    <select name="bulan" class="form-select" style="min-width:120px;">
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ sprintf('%02d', $i) }}"
                                                {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                                        @endfor
                                    </select>
                                    <select name="tahun" class="form-select" style="min-width:100px;">
                                        @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                                {{ $y }}</option>
                                        @endfor
                                    </select>
                                    <button class="btn btn-outline-success" type="submit">Filter</button>
                                </form>
                                <button class="btn btn-danger rounded-3 fw-bold produk-btn-tambah-keluar"><i
                                        class="bi bi-plus-circle me-2"></i>Tambah Produk Keluar</button>
                            </div>
                            <div class="table-responsive">
                                <table
                                    class="table table-hover table-borderless align-middle rounded-4 shadow-sm overflow-hidden produk-table w-100">
                                    <thead class="table-danger sticky-top">
                                        <tr>
                                            <th style="min-width:40px" class="text-center">No</th>
                                            <th>Nama Produk</th>
                                            <th>Kategori</th>
                                            <th>Isi per Kemasan</th>
                                            <th class="text-center">Satuan</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-center">Stok Sekarang</th>
                                            <th class="text-center">Tanggal Keluar</th>
                                            <th>Gudang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($produkKeluars as $keluar)
                                            <tr>
                                                <td class="text-center text-muted fw-semibold">{{ $loop->iteration }}</td>
                                                <td class="fw-semibold text-danger">{{ $keluar->produk->nama ?? '-' }}
                                                </td>
                                                <td>
                                                    @if($keluar->produk && $keluar->produk->kategori)
                                                        <span class="badge bg-warning text-dark fw-semibold px-3 py-2">{{ $keluar->produk->kategori->nama }}</span>
                                                    @else
                                                        <span class="badge bg-secondary text-white fw-semibold px-3 py-2">-</span>
                                                    @endif
                                                </td>
                                                <td>{{ $keluar->produk->isi_per_kemasan ?? '-' }}</td>
                                                <td class="text-center">{{ $keluar->produk->satuan ?? '-' }}</td>
                                                <td class="text-center">{{ $keluar->jumlah }}</td>
                                                <td class="text-center">
                                                    @php
                                                        $stokSekarang = $keluar->produk->stokGudangs
                                                            ->where('gudang_id', $keluar->gudang_id)
                                                            ->first();
                                                        $jumlahStokSekarang = $stokSekarang ? $stokSekarang->jumlah : 0;
                                                    @endphp
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        <span
                                                            class="fw-bold text-success">{{ $jumlahStokSekarang }}</span>
                                                        <small class="text-muted">unit</small>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-danger text-white fw-semibold px-3 py-2">
                                                        {{ \Carbon\Carbon::parse($keluar->tanggal_keluar)->format('d/m/Y') }}
                                                    </span>
                                                </td>
                                                <td>{{ $keluar->produk->gudang->nama ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Modal tambah produk keluar -->
                            <div class="modal fade" id="modalTambahProdukKeluar" tabindex="-1"
                                aria-labelledby="modalTambahProdukKeluarLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow-lg border-0"
                                        style="background: linear-gradient(120deg, #f8fafc 60%, #e9f7ef 100%);">
                                        <form id="formTambahProdukKeluar" method="POST"
                                            action="{{ route('dashboard.produkkeluar.store') }}">
                                            @csrf
                                            <div class="modal-header border-0 pb-0"
                                                style="background: linear-gradient(90deg, #dc354511 0%, #fff 100%);">
                                                <div class="d-flex align-items-center gap-3 w-100">
                                                    <span
                                                        class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-25 rounded-circle"
                                                        style="width:40px;height:40px;">
                                                        <i class="bi bi-box-arrow-up text-danger"
                                                            style="font-size:1.5rem;"></i>
                                                    </span>
                                                    <div>
                                                        <h5 class="modal-title fw-bold text-danger mb-0"
                                                            id="modalTambahProdukKeluarLabel">Tambah Produk Keluar</h5>
                                                        <small class="text-muted">Catat produk keluar dari gudang</small>
                                                    </div>
                                                    <button type="button" class="btn-close ms-auto"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                            </div>
                                            <div class="modal-body pt-3">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Produk</label>
                                                    <select name="produk_id" class="form-select" required>
                                                        <option value="">Pilih Produk</option>
                                                        @foreach ($produks as $produk)
                                                            @if ($produk->harga_jual)
                                                                <option value="{{ $produk->id }}">
                                                                    {{ $produk->nama }} ({{ $produk->isi_per_kemasan }}
                                                                    {{ $produk->satuan }}) - Rp
                                                                    {{ number_format($produk->harga_jual, 0, ',', '.') }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted">Hanya produk yang sudah memiliki harga jual
                                                        yang dapat dipilih</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Jumlah</label>
                                                    <input type="number" name="jumlah" class="form-control"
                                                        min="1" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Tanggal Keluar</label>
                                                    <input type="date" name="tanggal_keluar" class="form-control"
                                                        value="{{ date('Y-m-d') }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 pt-3 pb-4">
                                                <button type="button" class="btn btn-secondary rounded-3 px-4"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit"
                                                    class="btn btn-danger fw-bold px-4 shadow">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    document.querySelectorAll('.produk-btn-tambah-keluar').forEach(btn => {
                                        btn.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            var modal = new bootstrap.Modal(document.getElementById(
                                                'modalTambahProdukKeluar'));
                                            modal.show();
                                        });
                                    });

                                    // SweetAlert untuk form produk keluar
                                    document.getElementById('formTambahProdukKeluar').addEventListener('submit', function(e) {
                                        const submitBtn = this.querySelector('button[type="submit"]');
                                        const originalText = submitBtn.innerHTML;

                                        submitBtn.innerHTML =
                                            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
                                        submitBtn.disabled = true;

                                        // Form akan di-submit secara normal, SweetAlert akan muncul dari session message
                                    });
                                });
                            </script>
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>

        .card-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 32px 0 rgba(34, 139, 34, 0.12);
            border: 1px solid rgba(34, 139, 34, 0.1);
            transition: box-shadow 0.25s ease;
            overflow: visible !important;
        }

        .card-glass:hover {
            box-shadow: 0 12px 48px 0 rgba(34, 139, 34, 0.18);
        }

        .produk-btn-tambah {
            font-size: 1.05em;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px 0 rgba(34, 139, 34, 0.12);
            transition: background 0.25s, color 0.25s, box-shadow 0.25s;
        }

        .produk-btn-tambah:hover {
            filter: brightness(0.9);
            box-shadow: 0 6px 20px 0 rgba(34, 139, 34, 0.2);
        }

        .nav-tabs.produk-tab-anim .nav-link {
            border: none;
            border-radius: 0.75rem 0.75rem 0 0;
            color: #198754;
            font-weight: 600;
            background: #e9f7ef;
            margin-right: 6px;
            transition: background 0.25s, color 0.25s, box-shadow 0.25s;
            box-shadow: 0 2px 8px 0 rgba(34, 139, 34, 0.05);
            padding: 0.5rem 1.25rem;
        }

        .nav-tabs.produk-tab-anim .nav-link.active {
            background: #198754;
            color: #fff;
            box-shadow: 0 6px 20px 0 rgba(34, 139, 34, 0.15);
        }

        .table {
            border-radius: 1rem;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 20px 0 rgba(34, 139, 34, 0.08);
            transition: box-shadow 0.25s ease;
            font-size: 0.95rem;
        }

        .table-hover tbody tr:hover {
            background: #e9f7ef;
            transition: background 0.25s ease;
        }

        .table thead th {
            font-weight: 700;
            color: #198754;
            border-bottom: 2px solid #198754;
            vertical-align: middle;
        }

        .badge {
            font-size: 0.85em;
            font-weight: 600;
            border-radius: 1rem;
            padding: 0.35em 0.9em;
            letter-spacing: 0.03em;
        }

        .btn-outline-primary {
            border-radius: 0.5rem;
            padding: 0.25rem 0.6rem;
            font-size: 0.85rem;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .btn-outline-primary:hover {
            background-color: #198754;
            color: #fff;
            border-color: #198754;
        }

        .btn-outline-danger {
            border-radius: 0.5rem;
            padding: 0.25rem 0.6rem;
            font-size: 0.85rem;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff;
            border-color: #dc3545;
        }

        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 2;
        }


    </style>

    <!-- Modal tambah kategori -->
    <div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-labelledby="modalTambahKategoriLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg border-0">
                <form id="formTambahKategori" method="POST" action="{{ route('dashboard.kategori.store') }}">
                    @csrf
                    <div class="modal-header border-0 pb-0"
                        style="background: linear-gradient(90deg, #0d6efd11 0%, #fff 100%);">
                        <div class="d-flex align-items-center gap-3 w-100">
                            <span
                                class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-25 rounded-circle"
                                style="width:40px;height:40px;">
                                <i class="bi bi-tags text-primary" style="font-size:1.5rem;"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold text-primary mb-0" id="modalTambahKategoriLabel">Tambah
                                    Kategori</h5>
                                <small class="text-muted">Tambah kategori produk baru</small>
                            </div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body pt-3">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kategori</label>
                            <input type="text" name="nama"
                                class="form-control @error('nama', 'kategoriErrors') is-invalid @enderror" required>
                            @error('nama', 'kategoriErrors')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-3 pb-4">
                        <button type="button" class="btn btn-secondary rounded-3 px-4"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.kategori-btn-tambah').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var modal = new bootstrap.Modal(document.getElementById('modalTambahKategori'));
                    modal.show();
                });
            });

            // SweetAlert untuk form tambah kategori
            document.getElementById('formTambahKategori').addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
                submitBtn.disabled = true;

                // Form akan di-submit secara normal, SweetAlert akan muncul dari session message
            });

            // Auto open modal if validation error
            @if ($errors->kategoriErrors->any())
                var modal = new bootstrap.Modal(document.getElementById('modalTambahKategori'));
                modal.show();
            @endif
        });
    </script>

    <script>
        // Animasi transisi tab
        document.addEventListener('DOMContentLoaded', function() {
            const tabLinks = document.querySelectorAll('.produk-tab-anim .nav-link');
            tabLinks.forEach(link => {
                link.addEventListener('show.bs.tab', function(e) {
                    const tabPane = document.querySelector(e.target.dataset.bsTarget);
                    if (tabPane) {
                        tabPane.style.opacity = 0;
                        setTimeout(() => {
                            tabPane.style.opacity = 1;
                        }, 120);
                    }
                });
            });
        });



        // Fungsi untuk edit produk
        function editProduk(produkId) {
            Swal.fire({
                title: 'Edit Produk',
                text: 'Fitur edit produk akan segera tersedia!',
                icon: 'info',
                confirmButtonText: 'OK',
                confirmButtonColor: '#0d6efd'
            });
        }

        // Fungsi untuk delete produk
        function deleteProduk(produkId, produkNama) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus produk "${produkNama}"? Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // TODO: Implement delete functionality
                    Swal.fire({
                        title: 'Fitur Hapus',
                        text: 'Fitur hapus produk akan segera tersedia!',
                        icon: 'info',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0d6efd'
                    });
                }
            });
        }


    </script>
    @if (session('success'))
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

    @if (session('error'))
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
