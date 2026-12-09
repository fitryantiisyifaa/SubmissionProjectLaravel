<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // 1. Inner join
    public function inner()
    {
        $data = Peminjaman::join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->join('buku', 'buku.id', '=', 'peminjaman.buku_id')
            ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return view('perpustakaan.join.inner', compact('data'));
    }

    // 2. Left join
    public function left()
    {
        $data = Anggota::leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
            ->select('anggota.nama', 'peminjaman.tanggal_pinjam')
            ->get();

        return view('perpustakaan.join.left', compact('data'));
    }

    // 3. Eager loading
    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('perpustakaan.join.relasi', compact('data'));
    }

    // 4. has()
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('perpustakaan.join.aktif', compact('data'));
    }

    // 5. withCount()
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('perpustakaan.join.jumlah', compact('data'));
    }
}