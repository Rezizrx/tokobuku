@extends('layouts.master')

@section('content')
<div class="title">Daftar Transaksi</div>

<form method="GET" action="{{ route('transaksi.index') }}" class="mb-3 row g-2">
    <div class="col-md-3">
        <input type="text" name="kode" class="form-control" placeholder="Kode transaksi" value="{{ request('kode') }}">
    </div>
    <div class="col-md-2">
        <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
    </div>
    <div class="col-md-2">
        <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
    </div>
    <div class="col-md-2">
        <input type="number" name="min_total" class="form-control" placeholder="Min total" value="{{ request('min_total') }}">
    </div>
    <div class="col-md-2">
        <input type="number" name="max_total" class="form-control" placeholder="Max total" value="{{ request('max_total') }}">
    </div>
    <div class="col-md-1">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

@if($transaksi->count() == 0)
    <h4 class="text-center text-warning">Belum ada transaksi 😢</h4>
@else
<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Transaksi</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksi as $t)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $t->kode_transaksi }}</td>
            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
            <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
            <td>
                <a href="{{ route('transaksi.show', $t->id) }}" class="btn btn-info btn-sm">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection
