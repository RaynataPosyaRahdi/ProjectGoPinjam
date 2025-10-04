<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | GoPinjam</title>
    <link href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; margin:0; background:#f8f9fa; }
        .navbar { background:#fff; box-shadow:0 2px 6px rgba(0,0,0,0.05); padding:1rem 2rem; }
        .navbar-item { color:#111; transition:0.3s; }
        .navbar-item:hover { color:#00AA13 !important; background:transparent !important; }
        .navbar-brand .navbar-item strong { color:#111 !important; pointer-events:none; }
        .sidebar { width:220px; background:#fff; min-height:100vh; padding:2rem 1rem; box-shadow:2px 0 12px rgba(0,0,0,0.05); }
        .sidebar h2 { margin-bottom:1rem; font-weight:700; color:#111; }
        .sidebar ul { list-style:none; padding-left:0; }
        .sidebar ul li { margin-bottom:1rem; }
        .sidebar ul li a { color:#111; text-decoration:none; transition:0.3s; display:block; padding:0.4rem 0.6rem; border-radius:6px; }
        .sidebar ul li a:hover, .sidebar ul li a.active { color:#00AA13; background:#e8f5e9; }
        .main-content { flex:1; padding:2rem; }
        .level { margin-bottom:2rem; }
        .footer { padding:20px 0; background:#f8f9fa; font-size:0.8rem; color:#00AA13; text-align:center; }
        .fade-in { animation: fadeIn 0.8s ease forwards; opacity:0; }
        @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }
        button.button.is-danger { background:#FF3860; border:none; transition:0.3s; }
        button.button.is-danger:hover { background:#e32b4d; }
        .dropdown { position: relative; }
        .dropdown-content { display: none; position: absolute; background:#fff; min-width:180px; box-shadow:0 2px 8px rgba(0,0,0,0.15); border-radius:6px; z-index:100; right:0; }
        .dropdown-content a, .dropdown-content form button { display:block; padding:0.5rem 1rem; text-decoration:none; color:#111; background:none; border:none; width:100%; text-align:left; cursor:pointer; }
        .dropdown:hover .dropdown-content { display:block; }
        .dropdown-content a:hover, .dropdown-content form button:hover { background:#f0f0f0; color:#00AA13; }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <a class="navbar-item" href="{{ route('welcome') }}">
                <img src="{{ asset('image/gojek.jpeg') }}" width="32" height="32" alt="Logo GoPinjam">
                <strong style="margin-left:8px;">GoPinjam</strong>
            </a>
        </div>

        <div class="navbar-end">
            <div class="navbar-item">
                @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="button is-rounded">
                        Logout
                    </button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- DASHBOARD -->
    <div style="display:flex;">

    <!-- SIDEBAR -->
        <aside class="sidebar fade-in">
            <h2>@yield('sidebar-title', 'Menu Admin')</h2>
            <ul>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.borrowings') }}" class="{{ request()->routeIs('admin.borrowings*') ? 'active' : '' }}">
                    Daftar Peminjam
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.items') }}" class="{{ request()->routeIs('admin.items*') ? 'active' : '' }}">
                    Inventaris Barang
                    </a>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content fade-in">
            <nav class="level">
                <div class="level-left">
                    <h1 class="title">@yield('title')</h1>
                </div>
                <div class="level-right">
                    <!-- tombol tambahan bisa ditambahkan di sini -->
                </div>
            </nav>

            @yield('content')
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer fade-in">
        <div class="content has-text-centered">
            <p><strong>GoPinjam</strong> — Aplikasi Inventaris Barang</p>
            <p style="font-size:0.7rem; color:#777;">&copy; 2025 Polman Bandung. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
