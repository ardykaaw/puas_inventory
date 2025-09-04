@extends('layouts.main')
@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <h1 class="mb-4 text-dark fw-bold">Pengaturan Akun</h1>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card card-glass p-4 shadow-sm">
                            <div class="fw-bold text-success mb-2">Ubah Profil</div>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" class="form-control" value="Admin Bos">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="admin@admin.com">
                                </div>
                                <button class="btn btn-success px-4 fw-bold" type="submit">Simpan</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-glass p-4 shadow-sm">
                            <div class="fw-bold text-danger mb-2">Ganti Password</div>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Password Lama</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control">
                                </div>
                                <button class="btn btn-danger px-4 fw-bold" type="submit">Ganti Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection

