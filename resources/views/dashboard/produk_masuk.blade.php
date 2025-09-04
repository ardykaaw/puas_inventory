@extends('layouts.main')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 d-none d-md-block p-0">
            @include('components.sidebar')
        </div>
        <div class="col-md-10 px-md-4">
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 sticky-top" style="border-radius:1rem; top:0; z-index:1040;">
                <div class="container-fluid">
                    <span class="navbar-brand text-success fw-bold">Gudang PT PUAS</span>
                </div>
            </nav>
            <main class="main-content modern-bg p-4" style="min-height: 100vh;">
                <h1 class="mb-4 text-success fw-bold">Manajemen Produk Masuk</h1>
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
            </main>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection
