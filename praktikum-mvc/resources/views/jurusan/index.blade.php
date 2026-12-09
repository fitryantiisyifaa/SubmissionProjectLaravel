
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        h1 {
            margin-bottom: 10px;
        }

        table {
            border-collapse: collapse;
            margin-top: 20px;
            width: 600px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #8fce9b;
            padding: 12px;
            width: 575px;
            margin: 15px 0;
        }
    </style>
</head>
<body>

    <h1>Data Jurusan</h1>
    <p>Daftar data jurusan yang tersimpan.</p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->jenjang }}</td>
                    <td>{{ $jurusan->akreditasi }}</td>
                    <td>{{ $jurusan->keterangan }}</td>
                    <td>
                        <a href="{{ route('jurusan.edit', $jurusan->id) }}">
                            Ubah
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data jurusan: {{ $jurusans->count() }}</p>

</body>
</html>
