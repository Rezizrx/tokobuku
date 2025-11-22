@extends('layouts.master')

@section('content')

<div class="title">Keranjang Belanja</div>

<div class="card p-4">

    @if(!$cart || count($cart) == 0)
        <h4 class="text-center text-warning">Keranjang masih kosong 😢</h4>
    @else

        <table class="table table-dark table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                    <th width="120px">Aksi</th>
                </tr>
            </thead>
            <tbody>

                @php $grandTotal = 0; @endphp

                @foreach($cart as $id => $item)
                @php
                    $total = $item['harga'] * $item['jumlah'];
                    $grandTotal += $total;
                    
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['judul'] }}</td>
                    <td>{{ $item['jumlah'] }}</td>
                    <td>Rp {{ number_format($item['harga'],0,',','.') }}</td>
                    <td>Rp {{ number_format($total,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                @endforeach

                <tr class="table-secondary text-dark">
                    <th colspan="4" class="text-end">TOTAL BAYAR :</th>
                    <th colspan="2">Rp {{ number_format($grandTotal,0,',','.') }}</th>
                </tr>

            </tbody>
        </table>

        <div class="text-end mt-3">
            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <button class="btn btn-success px-4"
                        onclick="return confirm('Yakin ingin checkout?')">
                    Checkout
                </button>
            </form>
        </div>

    @endif

</div>

@endsection
