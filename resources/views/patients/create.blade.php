<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <title>Tambah Pasien Baru</title>
    <style>body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-4 text-center">Form Pasien Baru</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('patients.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Charles" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="charles@email.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Foto Pasien</label>
                            <input type="file" name="photo" class="form-control rounded-3 @error('photo') is-invalid @enderror" required>
                            <small class="text-muted">Gunakan file JPG/PNG (Max 2MB)</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold shadow-sm">Simpan Data Pasien</button>
                        <a href="{{ route('patients.index') }}" class="btn btn-link w-100 mt-2 text-decoration-none">Kembali ke Daftar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>