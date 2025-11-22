<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Toko Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0d0d0d, #1b1b3a);
            color: #ffffff;
            transition: background 0.3s, color 0.3s;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0d47a1;
            padding-top: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.4);
            transition: width 0.3s;
        }
        .sidebar.collapsed { width: 70px; }
        .sidebar a {
            text-decoration: none;
            color: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            font-size: 16px;
            font-weight: 500;
            border-radius: 8px;
            margin: 5px 10px;
            transition: background 0.3s, transform 0.2s;
        }
        .sidebar a i { margin-right: 10px; font-size: 1.2rem; }
        .sidebar.collapsed a span { display: none; }
        .sidebar a:hover { background: rgba(255,255,255,0.2); transform: translateX(5px); }
        .sidebar a.active { background: rgba(255,255,255,0.3); }

        /* Content */
        .content-area {
            margin-left: 260px;
            padding: 40px;
            transition: margin-left 0.3s;
        }
        .sidebar.collapsed ~ .content-area { margin-left: 90px; }

        /* Card */
        .card {
            background: #27293d;
            color: #fff;
            border-radius: 12px;
            border: none;
            transition: transform 0.3s, background 0.3s;
        }
        .card:hover { transform: translateY(-5px); }

        .title { font-size: 30px; font-weight: 700; margin-bottom: 20px; }

        /* Badge animasi */
        .badge-animate { animation: pulse 0.5s ease; }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }

        /* Dark mode */
        body.dark-mode {
            background: linear-gradient(135deg, #0a0a0a, #141430);
            color: #e0e0e0;
        }
        body.dark-mode .sidebar { background: #1b1b3a; }
        body.dark-mode .sidebar a { color: #e0e0e0; }
        body.dark-mode .sidebar a.active, body.dark-mode .sidebar a:hover { background: rgba(255,255,255,0.2); }
        body.dark-mode .card { background: #1f1f2e; color: #e0e0e0; }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        <button class="btn btn-light btn-sm ms-3 mb-3" id="toggleSidebar">☰</button>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house"></i><span>Dashboard</span>
        </a>
        <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <i class="bi bi-book"></i><span>Buku</span>
        </a>
        <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
            <i class="bi bi-cart"></i><span>Keranjang</span>
            @php $cartCount = session()->get('cart') ? count(session()->get('cart')) : 0; @endphp
            @if($cartCount > 0)
                <span class="badge bg-warning text-dark ms-auto badge-animate">{{ $cartCount }}</span>
            @endif
        </a>
        <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i><span>Transaksi</span>
        </a>

    </div>

    {{-- Content --}}
    <div class="content-area">
        @yield('content')
    </div>

    {{-- Toast notifikasi --}}
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
        <div id="toastCart" class="toast align-items-center text-white bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    Buku berhasil ditambahkan ke keranjang!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');

    toggleBtn.addEventListener('click', function(){
        sidebar.classList.toggle('collapsed');
    });



    // Toast notifikasi
    const toastCartEl = document.getElementById('toastCart');
    if(@json(session('success'))){
        const toast = new bootstrap.Toast(toastCartEl);
        toast.show();
    }
</script>
</body>
</html>
