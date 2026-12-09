<?php
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
return view('welcome');
});
Route::get('/sapa', function () {
return 'Selamat datang di Aplikasi Perpustakaan Kampus!';
});
// Arrow function (lebih ringkas)
Route::get('/tanggal', fn () => now()->translatedFormat('l, d F Y'));
// Mengembalikan data JSON
Route::get('/info', fn () => [
'aplikasi' => 'Perpustakaan Kampus',
'versi' => '1.0',
'framework' => 'Laravel 13',
]);

// Parameter wajib
Route::get('/anggota/{nama}', function (string $nama) {
return "Anggota perpustakaan: {$nama}";
});
// Parameter opsional (beri nilai default)
Route::get('/rak/{genre?}', function (?string $genre = 'umum') {
return "Menampilkan rak buku genre: {$genre}";
});
// Lebih dari satu parameter
Route::get('/buku/{kategori}/tahun/{tahun}', function (string $kategori, int
$tahun) {
return "Buku kategori {$kategori} terbitan tahun {$tahun}";
});

Route::get('/peminjaman/{id}', function (int $id) {
return "Detail peminjaman nomor {$id}";
})->whereNumber('id');
Route::get('/penulis/{nama}', function (string $nama) {
return "Penulis: {$nama}";
})->whereAlpha('nama');
Route::get('/isbn/{isbn}', function (string $isbn) {
return "ISBN: {$isbn}";
})->where('isbn', '[0-9]{13}');
Route::get('/status/{status}', function (string $status) {
return "Status peminjaman: {$status}";
})->whereIn('status', ['dipinjam', 'dikembalikan', 'terlambat']);

// Route::view tidak memerlukan closure
Route::view('/layanan', 'layanan')->name('layanan');
Route::get('/bantuan', function () {
return view('bantuan', ['telepon' => '(024) 1234567']);
})->name('bantuan');

Route::prefix('petugas')->name('petugas.')->group(function () {
Route::get('/beranda', fn () => 'Beranda Petugas')
->name('beranda'); // URL: /petugas/beranda, nama: petugas.beranda
Route::get('/laporan', fn () => 'Laporan Peminjaman')
->name('laporan'); // URL: /petugas/laporan, nama: petugas.laporan

Route::get('/anggota/{id}', function ($id) {
        return 'Detail Anggota dengan ID: ' . $id;
    })->name('anggota');
});

Route::redirect('/home', '/');
// Redirect permanen (kode 301)
Route::permanentRedirect('/katalog-lama', '/info');
// Dieksekusi bila tidak ada route yang cocok (letakkan paling bawah)
Route::fallback(function () {
return response('Maaf, halaman yang Anda cari tidak tersedia.', 404);
});


use App\Http\Controllers\ProdukController; 
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
/*Route::get('/produk/{id}', function ($id) {
    return 'Produk #'. id;
});*/

//mahasiswa
use App\Http\Controllers\MahasiswaController;
Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])->name('mahasiswa.daftar');
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
Route::get('/profil', [MahasiswaController::class, 'profil'])->name('mahasiswa.profil');

//routes jurusan


use App\Http\Controllers\JurusanController;
Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
Route::get('/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
Route::post('/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');

Route::get('/jurusan/{jurusan}/edit',
    [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{jurusan}',
    [JurusanController::class, 'update'])
    ->name('jurusan.update');



use App\Http\Controllers\MataKuliahController;

// Route untuk menampilkan daftar mata kuliah
Route::get('/matakuliah', [MataKuliahController::class, 'index'])->name('matakuliah.index');
// Route untuk menampilkan form tambah data
Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])->name('matakuliah.create');
// Route untuk memproses penyimpanan data
Route::post('/matakuliah', [MataKuliahController::class, 'store'])->name('matakuliah.store');
// Route untuk menampilkan detail mata kuliah berdasarkan ID
Route::get('/matakuliah/{id}', [MataKuliahController::class, 'show'])->name('matakuliah.show');

use App\Http\Controllers\BeritaController;

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');

use App\Http\Controllers\PeminjamanController;

Route::get('/', fn () => redirect('/inner'));

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
});