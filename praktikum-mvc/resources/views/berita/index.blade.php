<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Berita</title>
</head>
<body>
    <h2>Daftar Data Berita</h2>

    <a href="/berita/create">+ Tambah Berita</a>
    <br><br>

    @if (session('success'))
        <div style="color: green; background: #e8f8ee; padding: 10px; margin-bottom: 12px; border: 1px solid green;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Kategori Berita</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($beritas as $index => $berita)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $berita->judul_berita }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($berita->isi_berita, 100) }}</td>
                    <td>{{ $berita->kategori_berita }}</td>
                    <td>{{ $berita->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>