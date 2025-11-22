@extends('layouts.master')

@section('content')
<div class="title">Detail Transaksi - {{ $transaksi->kode_transaksi }}</div>

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksi->items as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->jumlah }}</td>
            <td>Rp {{ number_format($item->harga,0,',','.') }}</td>
            <td>Rp {{ number_format($item->total,0,',','.') }}</td>
        </tr>
        @endforeach
        <tr class="table-secondary text-dark">
            <th colspan="4" class="text-end">TOTAL BAYAR:</th>
            <th>Rp {{ number_format($transaksi->total_harga,0,',','.') }}</th>
        </tr>
    </tbody>
</table>
@endsection
