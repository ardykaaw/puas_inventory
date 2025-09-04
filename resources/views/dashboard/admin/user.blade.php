@extends('layouts.main')

@section('content')
<div class="container-xl mt-4">
    <div class="card bg-green-lt border-0 rounded-3">
        <div class="card-body">
            <main class="main-content p-4">
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="text-dark fw-bold mb-1">Manajemen User/Karyawan</h1>
                        <p class="text-muted mb-0">Kelola semua user dan karyawan dalam sistem</p>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="text-end">
                            <div class="h4 fw-bold text-primary mb-0">{{ $users->count() }}</div>
                            <small class="text-muted">Total User</small>
                        </div>
                        <button class="btn btn-primary px-4 py-2 fw-bold d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
                            </svg>
                            Tambah User
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold text-dark">Daftar User</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center px-4 py-3">No</th>
                                        <th class="border-0 px-4 py-3">User</th>
                                        <th class="border-0 px-4 py-3">Role</th>
                                        <th class="border-0 px-4 py-3">Gudang</th>
                                        <th class="border-0 text-center px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $index => $user)
                                    <tr>
                                        <td class="text-center text-muted fw-semibold px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                                    <svg width="20" height="20" fill="currentColor" class="text-primary" viewBox="0 0 24 24">
                                                        <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                                    <small class="text-muted">{{ $user->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($user->role === 'bos')
                                                <span class="badge bg-danger text-light px-3 py-2">Admin</span>
                                            @else
                                                <span class="badge bg-primary text-light px-3 py-2">Karyawan</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($user->gudang)
                                                <span class="badge bg-success text-light px-3 py-2">{{ $user->gudang->nama }}</span>
                                            @else
                                                <span class="badge bg-secondary text-light px-3 py-2">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center px-4 py-3">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-outline-primary btn-sm rounded-circle" title="Edit" onclick="editUser({{ $user->id }})" style="width: 32px; height: 32px;">
                                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                                    </svg>
                                                </button>
                                                @if($user->role !== 'bos' || $users->where('role', 'bos')->count() > 1)
                                                <button class="btn btn-outline-danger btn-sm rounded-circle" title="Hapus" onclick="deleteUser({{ $user->id }})" style="width: 32px; height: 32px;">
                                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                                    </svg>
                                                </button>
                                                @endif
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

<!-- Modal Tambah User -->
<div class="modal fade" id="tambahUserModal" tabindex="-1" aria-labelledby="tambahUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="tambahUserModalLabel">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahUserForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8">
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role</label>
                        <select class="form-select" id="role" name="role" required onchange="toggleGudangField()">
                            <option value="">Pilih Role</option>
                            <option value="bos">Admin</option>
                            <option value="karyawan">Karyawan</option>
                        </select>
                        <small class="text-muted">Pilih "Karyawan" untuk melihat field gudang</small>
                    </div>
                    <div class="mb-3" id="gudangField" style="display: none;">
                        <label for="gudang_id" class="form-label fw-semibold">Gudang</label>
                        <select class="form-select" id="gudang_id" name="gudang_id">
                            <option value="">Pilih Gudang</option>
                            @foreach($gudangs as $gudang)
                                <option value="{{ $gudang->id }}">{{ $gudang->nama }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Total gudang tersedia: {{ $gudangs->count() }}</small>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Simple JavaScript functions
function toggleGudangField() {
    const role = document.getElementById('role').value;
    const gudangField = document.getElementById('gudangField');
    const gudangSelect = document.getElementById('gudang_id');
    
    if (role === 'karyawan') {
        gudangField.style.display = 'block';
        gudangSelect.required = true;
    } else {
        gudangField.style.display = 'none';
        gudangSelect.required = false;
        gudangSelect.value = '';
    }
}

// Add user form submission
document.getElementById('tambahUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Client-side validation
    const password = document.getElementById('password').value;
    const passwordConfirmation = document.getElementById('password_confirmation').value;
    
    if (password !== passwordConfirmation) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Password dan konfirmasi password tidak cocok!',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan...';
    submitBtn.disabled = true;
    
    // Get form data
    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        password_confirmation: document.getElementById('password_confirmation').value,
        role: document.getElementById('role').value,
        gudang_id: document.getElementById('gudang_id').value
    };
    
    // Validate required fields
    if (!formData.name || !formData.email || !formData.password || !formData.password_confirmation || !formData.role) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Semua field wajib diisi!',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        return;
    }
    
    // Validate gudang for karyawan role
    if (formData.role === 'karyawan' && !formData.gudang_id) {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Gudang wajib dipilih untuk role Karyawan!',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        return;
    }
    
    // Send request
    fetch('/dashboard/user', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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
            text: 'Terjadi kesalahan saat menambahkan user. Silakan coba lagi.',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#dc3545'
        });
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Simple functions for edit and delete
function editUser(userId) {
    console.log('Edit user:', userId);
    // TODO: Implement edit functionality
}

function deleteUser(userId) {
    console.log('Delete user:', userId);
    // TODO: Implement delete functionality
}
</script>

@endsection
