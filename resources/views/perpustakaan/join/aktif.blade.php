@extends('perpustakaan.layouts.app')
@section('judul', 'Anggota Aktif: has()')

@section('isi')
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
    </tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
    </tr>
    @endforeach
</table>
@endsection