@extends('layouts.master')

@section('content')
<div class="title">Daftar Buku</div>

<a href="{{ route('buku.create') }}" class="btn btn-success mb-3">Tambah Buku</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach($bukus as $b)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->penulis }}</td>
        <td>Rp {{ number_format($b->harga,0,',','.') }}</td>
        <td>{{ $b->stok }}</td>
        <td>
            <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('buku.destroy', $b->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
            </form>

            {{-- Tombol tambah ke keranjang --}}
            <a href="{{ route('cart.add', $b->id) }}" class="btn btn-success btn-sm mt-1">
                + Keranjang
            </a>
        </td>
    </tr>
    @endforeach
</tbody>
    
</table>
@endsection
