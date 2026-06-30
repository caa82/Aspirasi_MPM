<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Aspirasi Mahasiswa Politeknik Astra')</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="Sistem Aspirasi Mahasiswa Politeknik Astra - Wadah penyaluran aspirasi mahasiswa kepada pihak kampus yang dikelola oleh MPM.">
    <meta name="author" content="MPM Politeknik Astra">
    
    <!-- Custom Vanilla CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Navigation Header -->
    <header class="navbar">
        <div class="container navbar-container">
            <a href="{{ route('home') }}" class="navbar-brand" style="display: flex; align-items: center; gap: 8px;">
                <img src="{{ asset('img/logo_mpm.png') }}" alt="Logo MPM" style="height: 42px; width: 42px; border-radius: 50%; object-fit: cover; filter: drop-shadow(0 2px 4px rgba(139, 92, 246, 0.1));">
                <img src="{{ asset('img/logo_astra.png') }}" alt="Logo Astra" style="height: 42px; width: 42px; border-radius: 50%; object-fit: cover; filter: drop-shadow(0 2px 4px rgba(59, 130, 246, 0.1));">
                Aspirasi<span>Astra</span>
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('home') }}" class="nav-link {{ Route::is('home') ? 'active' : '' }}">Kirim Aspirasi</a>
                    </li>
                    <li>
                        <a href="{{ route('aspirasi.track') }}" class="nav-link {{ Route::is('aspirasi.track') ? 'active' : '' }}">Lacak Aspirasi</a>
                    </li>
                    <li>
                        <a href="{{ route('aspirasi.kinerja') }}" class="nav-link {{ Route::is('aspirasi.kinerja') ? 'active' : '' }}">Kinerja MPM</a>
                    </li>
                    <li>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="nav-link btn-nav-login">Login MPM</a>
                        @endauth
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Sistem Aspirasi Mahasiswa. Dikembangkan oleh <span>MPM Politeknik Astra</span>.</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
