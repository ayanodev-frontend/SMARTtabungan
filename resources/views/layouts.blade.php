<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTtabungan - Premium Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: 'Inter', sans-serif; }
        .glass-card { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 1.5rem; }
        .sidebar { background-color: #020617; border-right: 1px solid rgba(255, 255, 255, 0.05); width: 280px; min-height: 100vh; }
        .nav-link { color: #94a3b8; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; padding: 12px 20px !important; }
        .nav-link:hover { background: rgba(251, 191, 36, 0.1); color: #fbbf24; }
        .nav-link.active { background: linear-gradient(to right, #fbbf24, #f59e0b); color: #0f172a !important; font-weight: bold; box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.3); }
        .content-area { flex-grow: 1; padding: 40px; height: 100vh; overflow-y: auto; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="d-flex">

    <div class="sidebar d-flex flex-column p-4 justify-content-between">
        <div>
            <div class="d-flex align-items-center mb-5 px-2">
                <div class="bg-amber-500 p-2 rounded-xl me-3">
                    <i class="bi bi-wallet2 fs-4 text-slate-900"></i>
                </div>
                <span class="fs-4 fw-black tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-amber-400 to-emerald-400">
                    SMARTtabungan
                </span>
            </div>

            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ url('/transaksi') }}" class="nav-link {{ Request::is('transaksi*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right me-3"></i> Menu Transaksi
                    </a>
                </li>
                <li>
                    <a href="{{ url('/target-impian') }}" class="nav-link {{ Request::is('target-impian*') ? 'active' : '' }}">
                        <i class="bi bi-trophy-fill me-3"></i> Target Impian
                    </a>
                </li>
            </ul>
        </div>

        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <div class="bg-info p-1 rounded-circle me-2">
                    <img src="https://ui-avatars.com/api/?name=fiermanc&background=0ea5e9&color=fff" class="rounded-circle" width="35">
                </div>
                <div class="overflow-hidden" style="max-width: 100px;">
                    <p class="m-0 fw-bold small text-white">{{ Auth::user()->name ?? 'fiermanc' }}</p>
                    <p class="m-0 text-slate-400" style="font-size: 10px;">Premium User</p>
                </div>
            </div>
            <form action="{{ url('/logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-link text-danger p-2"><i class="bi bi-power fs-5"></i></button>
            </form>
        </div>
    </div>

    <div class="content-area">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>