
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        .form-container {
            border: 1px solid #999;
            padding: 15px;
            width: 380px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            margin-top: 8px;
        }

        textarea {
            resize: vertical;
        }

        button {
            padding: 8px 12px;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .cancel {
            margin-left: 10px;
        }
    </style>
</head>
<body>

    <h1>Ubah Data Jurusan</h1>
    <p>Silakan ubah data jurusan pada form berikut.</p>

    <div class="form-container">
        <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kode Jurusan</label><br>
                <input type="text" name="kode"
                    value="{{ old('kode', $jurusan->kode) }}">

                @error('kode')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Jurusan</label><br>
                <input type="text" name="nama"
                    value="{{ old('nama', $jurusan->nama) }}">

                @error('nama')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Jenjang</label><br>
                <select name="jenjang">
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="S1" {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>S2</option>
                    <option value="S3" {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>S3</option>
                </select>

                @error('jenjang')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Akreditasi</label><br>
                <select name="akreditasi">
                    <option value="">-- Pilih Akreditasi --</option>
                    <option value="Unggul" {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                    <option value="Terakreditasi" {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
                </select>

                @error('akreditasi')=
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Keterangan</label><br>
                <textarea name="keterangan" rows="4">{{ old('keterangan', $jurusan->keterangan) }}</textarea>

                @error('keterangan')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan Perubahan</button>
            <a class="cancel" href="{{ route('jurusan.index') }}">Batal</a>
        </form>
    </div>

</body>
</html>
