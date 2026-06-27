<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Platform Kuis</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body { background: #f1f5f9; }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: #1e293b;
            color: white;
            overflow-y: auto;
        }
        
        .sidebar .brand {
            padding: 20px;
            border-bottom: 1px solid #334155;
            text-align: center;
        }
        
        .sidebar .brand h5 { margin: 0; color: #60a5fa; }
        
        .sidebar nav a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            border-left: 3px solid transparent;
        }
        
        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #334155;
            color: white;
            border-left-color: #60a5fa;
        }
        
        .sidebar nav a i { margin-right: 10px; width: 20px; }
        
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
        }
        
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s;
        }
        
        .stat-card:hover { transform: translateY(-3px); }
    </style>
    
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <div class="sidebar">
        <div class="brand">
            <h5><i class="bi bi-pc-display"></i> Admin Panel</h5>
            <small>Platform Kuis</small>
            <div class="mt-2">
                <small class="text-info">{{ Auth::user()->name }}</small>
            </div>
        </div>
        
        <nav class="mt-3">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.kuis.index') }}" class="{{ request()->is('admin/kuis*') ? 'active' : '' }}">
                <i class="bi bi-pc-display"></i> Kelola Kuis
            </a>
            <a href="#" class="{{ request()->is('admin/soal*') ? 'active' : '' }}">
                <i class="bi bi-question-circle"></i> Kelola Soal
            </a>
            <a href="#" class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
            <a href="#" class="{{ request()->is('admin/hasil*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Hasil Kuis
            </a>
            <a href="#" class="{{ request()->is('admin/siswa*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Siswa
            </a>
            
            <hr class="border-secondary mx-3">
            
            <a href="/" target="_blank">
                <i class="bi bi-house"></i> Lihat Website
            </a>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-link text-light w-100 text-start" style="padding: 12px 20px;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    {{-- Main Content --}}
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>@yield('page-title', 'Dashboard')</h4>
            <span class="text-muted">{{ now()->format('d M Y') }}</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>