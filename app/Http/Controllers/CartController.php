<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiItem;


class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add($id)
    {
          $buku = Buku::findOrFail($id);
    $cart = session()->get('cart', []);

    if (!isset($cart[$id])) {
        $cart[$id] = [
            "judul" => $buku->judul,
            "jumlah" => 1,
            "harga" => $buku->harga,
        ];
    } else {
        $cart[$id]["jumlah"]++;
    }

    session()->put('cart', $cart);

    return back()->with('success','Buku ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success','Buku dihapus dari keranjang');
    }
    public function checkout(Request $request)
{
    $cart = session()->get('cart', []);

    if(!$cart || count($cart) == 0) {
        return redirect()->back()->with('error','Keranjang masih kosong');
    }

    $grandTotal = 0;
    foreach($cart as $item) {
        $grandTotal += $item['harga'] * $item['jumlah'];
    }

    $transaksi = Transaksi::create([
        'kode_transaksi' => 'TRX-' . time(),
        'total_harga' => $grandTotal
    ]);

    foreach($cart as $id => $item) {
        $transaksi->items()->create([
            'buku_id' => $id,
            'judul' => $item['judul'],
            'jumlah' => $item['jumlah'],
            'harga' => $item['harga'],
            'total' => $item['harga'] * $item['jumlah']
        ]);
    }

    session()->forget('cart');

    return redirect()->route('transaksi.index')->with('success','Checkout berhasil!');
}

}
