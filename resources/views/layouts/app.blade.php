
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - MotoCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #202938;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            background: #17243a;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 17px;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            padding: 5px 12px 30px;
        }

        .brand span {
            color: #38bdf8;
        }

        .menu-label {
            color: #91a0b8;
            font-size: 11px;
            margin: 20px 12px 10px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 5px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #263c5d;
            color: white;
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .navbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e8edf4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .navbar h3 {
            font-size: 17px;
        }

        .profile {
            color: #64748b;
            font-size: 13px;
        }

        .content {
            padding: 30px 35px;
        }

        .page-title {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-description {
            color: #8290a3;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #e8edf4;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
            }

            .content {
                padding: 20px;
            }

            .navbar {
                padding: 0 20px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar">
        <div class="brand">Moto<span>Care.</span></div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="menu">
            <a href="{{ url('/') }}">▦ Dashboard</a>
        </nav>

        <div class="menu-label">MANAJEMEN DATA</div>

        <nav class="menu">
            <a href="{{ url('/pelanggan') }}">♙ Data Pelanggan</a>
            <a href="{{ url('/kendaraan') }}">🏍 Data Kendaraan</a>
        </nav>

        <div class="menu-label">TRANSAKSI SERVICE</div>

        <nav class="menu">
            <a href="{{ url('/daftar-service') }}">▤ Daftar Service</a>
            <a href="{{ url('/data-service') }}">🔧 Data Service</a>
            <a href="{{ url('/pembayaran') }}">▣ Pembayaran</a>
        </nav>
    </aside>

    <main class="main">
        <header class="navbar">
            <h3>@yield('page-heading', 'Dashboard')</h3>
            <div class="profile">Administrator | MotoCare</div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>

    @stack('scripts')
</body>
</html>
