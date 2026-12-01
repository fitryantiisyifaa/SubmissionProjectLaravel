<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita</title>
</head>
<body>
    <h2>Form Tambah Berita</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/berita" method="POST">
        @csrf

        <div style="margin-bottom: 10px;">
            <label for="judul_berita">Judul Berita</label><br>
            <input type="text" id="judul_berita" name="judul_berita" value="{{ old('judul_berita') }}" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label for="isi_berita">Isi Berita</label><br>
            <textarea id="isi_berita" name="isi_berita" rows="5" required>{{ old('isi_berita') }}</textarea>
        </div>

        <div style="margin-bottom: 10px;">
            <label for="kategori_berita">Kategori Berita</label><br>
            <select id="kategori_berita" name="kategori_berita" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach (['Politik', 'Ekonomi', 'Olahraga', 'Teknologi', 'Pendidikan'] as $kategori)
                    <option value="{{ $kategori }}" {{ old('kategori_berita') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Simpan Berita</button>
        <a href="/berita">Kembali ke Data Berita</a>
    </form>
</body>
</html>