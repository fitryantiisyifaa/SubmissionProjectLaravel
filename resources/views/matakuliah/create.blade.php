<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Tambah Mata Kuliah</h2>
    <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Kode Mata Kuliah</label>
            <input type="text" name="kode_matakuliah" class="form-control" value="{{ old('kode_matakuliah') }}">
        </div>
        <div class="mb-3">
            <label>Nama Mata Kuliah</label>
            <input type="text" name="nama_matakuliah" class="form-control" value="{{ old('nama_matakuliah') }}">
        </div>
        <div class="mb-3">
            <label>Jumlah SKS (1 - 6)</label>
            <input type="number" name="sks" class="form-control" value="{{ old('sks') }}" min="1" max="6">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</body>
</html>