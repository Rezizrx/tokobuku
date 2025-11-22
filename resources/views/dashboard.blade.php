@extends('layouts.master')

@section('content')
<div class="title">Dashboard</div>
<div class="row">
    <div class="col-md-4">
        <div class="card p-3 bg-primary text-white">
            <h5>Total Buku</h5>
            <h2>{{ \App\Models\Buku::count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 bg-success text-white">
            <h5>Total Transaksi</h5>
            <h2>{{ \App\Models\Transaksi::count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 bg-warning text-dark">
            <h5>Item di Keranjang</h5>
            <h2>{{ session()->get('cart') ? count(session()->get('cart')) : 0 }}</h2>
        </div>
    </div>
</div>
@endsection
