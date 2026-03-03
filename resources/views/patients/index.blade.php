<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard RS Charles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        .table thead { background-color: #f1f4f9; color: #4e5e7a; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        .patient-img { width: 45px; height: 45px; object-fit: cover; border-radius: 12px; border: 2px solid #fff; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-add { background: linear-gradient(45deg, #0d6efd, #0dcaf0); border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; transition: 0.3s; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4); }
        .badge-active { background-color: #e8fadf; color: #71dd37; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold text-dark mb-1">Manajemen Pasien</h2>
            <p class="text-muted">Kelola data pasien RS Charles secara efisien</p>
        </div>
        <div class="col-md-6 text-md-end align-self-center">
            <a href="{{ route('patients.create') }}" class="btn btn-primary btn-add text-white">
                <i class="fas fa-plus-circle me-2"></i> Tambah Pasien Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Profil</th>
                            <th>Nama Pasien</th>
                            <th>Email Kontak</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patients as $p)
                        <tr>
                            <td class="ps-4">
                                <img src="{{ asset($p->photo) }}" class="patient-img" alt="foto">
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $p->name }}</div>
                                <small class="text-muted">ID: #{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>{{ $p->email }}</td>
                            <td><span class="badge-active fw-bold">Terdaftar</span></td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('patients.edit', $p->id) }}" class="btn btn-outline-warning btn-sm border-0 me-2" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('patients.destroy', $p->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm border-0" onclick="return confirm('Hapus pasien ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/amber/no-data.svg" width="150" class="mb-3">
                                <p class="text-muted">Ups! Belum ada data pasien di RS Charles.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>