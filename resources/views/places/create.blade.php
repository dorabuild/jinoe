<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tempat Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0 text-center">Tambah Tempat Wisata</h4>
                    </div>
                    <div class="card-body p-4">

                        {{-- Pastikan enctype ada agar upload gambar jalan --}}
                        <form action="{{ route('places.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Nama Tempat</label>
                                <input type="text" name="name" class="form-control" required placeholder="Contoh: Lapangan Futsal A">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" required placeholder="Ceritakan detail tempat..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Harga per Jam (Rp)</label>
                                <input type="number" name="price_per_hour" class="form-control @error('price_per_hour') is-invalid @enderror" required value="{{ old('price_per_hour') }}">
                                @error('price_per_hour')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Lokasi</label>
                                <input type="text" name="location" class="form-control" required placeholder="Alamat lengkap atau koordinat">
                            </div>

                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih kategori yang sesuai dengan tempat kamu.</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label font-weight-bold">Upload Gambar Utama</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                                <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB.</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('places.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                                <button type="submit" class="btn btn-primary px-5 font-weight-bold">Simpan Tempat</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
