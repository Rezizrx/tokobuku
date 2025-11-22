<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // Daftar transaksi
    public function index(Request $request)
    {
        $query = Transaksi::query();

        if ($request->kode) {
            $query->where('kode_transaksi', 'LIKE', "%{$request->kode}%");
        }

        if ($request->tanggal_mulai) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->min_total) {
            $query->where('total_harga', '>=', $request->min_total);
        }

        if ($request->max_total) {
            $query->where('total_harga', '<=', $request->max_total);
        }

        $transaksi = $query->orderBy('created_at', 'DESC')->get();

        return view('transaksi.index', compact('transaksi'));
    }

    // Detail transaksi
    public function show($id)
    {
        $transaksi = Transaksi::with('items')->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }
}
