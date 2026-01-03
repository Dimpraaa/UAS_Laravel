<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafe Nusantara POS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #432818;
            --secondary-color: #99582a;
            --accent-color: #ffe6a7;
            --bg-color: #fdfbf7;
            --sidebar-width: 280px;
        }
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-color); color: #2d2d2d; overflow-x: hidden; }
        
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #ffffff;
            border-right: 1px solid rgba(0,0,0,0.05);
            padding: 30px;
            z-index: 1000;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            min-height: 100vh;
        }

        .nav-pills .nav-link {
            color: #666;
            font-weight: 500;
            padding: 12px 20px;
            margin-bottom: 8px;
            border-radius: 12px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-pills .nav-link:hover { background-color: #fff8f0; color: var(--secondary-color); }
        .nav-pills .nav-link.active { background-color: var(--primary-color); color: #fff; box-shadow: 0 10px 20px -10px rgba(67, 40, 24, 0.5); }
        
        .card { border: none; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); background: #fff; }
        .btn-primary { background-color: var(--secondary-color); border: none; padding: 12px 24px; border-radius: 12px; font-weight: 600; }
        .btn-primary:hover { background-color: var(--primary-color); }
        
        .stat-card-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-3 mb-5 px-2">
                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>
                <h5 class="fw-bold m-0 text-dark">KopiQ POS</h5>
            </div>

            <div class="nav flex-column nav-pills">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                
                <a href="{{ route('transaction.create') }}" class="nav-link {{ request()->routeIs('transaction.create') ? 'active' : '' }}">
                    <i class="bi bi-bag-check-fill"></i> Kasir
                </a>

                @if(auth()->user()->role == 'admin')
                <div class="text-uppercase text-muted fs-7 fw-bold mt-4 mb-2 px-3">Administrator</div>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam-fill"></i> Produk
                </a>
                <a href="{{ route('report') }}" class="nav-link {{ request()->routeIs('report') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
                @endif
            </div>
        </div>

        <div class="bg-light p-3 rounded-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="bg-white p-2 rounded-circle shadow-sm">
                    <i class="bi bi-person-circle text-secondary fs-5"></i>
                </div>
                <div style="line-height: 1.2;">
                    <small class="d-block fw-bold text-dark">{{ Auth::user()->name }}</small>
                    <small class="text-muted fs-7 text-capitalize">{{ Auth::user()->role }}</small>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm w-100 rounded-3">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @if(session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil', text: '{{ session('success') }}', timer: 1500, showConfirmButton: false });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({ icon: 'error', title: 'Oops...', text: '{{ session('error') }}' });
    </script>
    @endif
</body>
</html>