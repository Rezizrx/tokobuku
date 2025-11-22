<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        return view('dashboard', compact('totalBuku'));
    }
}
