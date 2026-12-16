<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            overflow-x: hidden;
        }
        .admin-wrapper {
            min-height: 100vh;
            display: flex;
        }
        .admin-sidebar {
            width: 250px;
            min-width: 250px;
            background-color: #262e3d;
            color: #cbd5e1;
            transition: margin-left 0.2s ease;
        }
        .admin-sidebar.collapsed {
            margin-left: -250px;
        }
        .admin-sidebar .brand-box {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 0.4px;
        }
        .admin-sidebar .menu-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 1rem 1.25rem 0.4rem;
            font-weight: 600;
        }
        .admin-sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.55rem 1.25rem;
            font-size: 0.9rem;
            border-radius: 0;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
            font-weight: 600;
        }
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: #f4f6f9;
        }
        .admin-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.75rem 1.5rem;
        }
        @media (max-width: 991.98px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1040;
                margin-left: -250px;
            }
            .admin-sidebar.show-mobile {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        {{-- Sidebar Kiri --}}
        <aside id="adminSidebar" class="admin-sidebar d-flex flex-column">
            <div class="brand-box d-flex align-items-center justify-content-between">
                <a href="{{ route('books.index') }}" class="text-white text-decoration-none">
                    PERPUSTAKAAN
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none text-white" id="closeSidebarBtn">
                    ×
                </button>
            </div>

            <div class="menu-label">Menu</div>
            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
                        Data Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('books.create') }}">
                        Tambah Buku
                    </a>
                </li>
            </ul>

            <div class="menu-label">Halaman Publik</div>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile') }}">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('catalog') }}">Katalog Buku</a>
                </li>
            </ul>

            <div class="p-3 border-top border-secondary border-opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">Logout</button>
                </form>
            </div>
        </aside>

        {{-- Area Kanan: Topbar + Konten + Footer --}}
        <div class="admin-main">
            <header class="admin-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3 flex-grow-1">
                    <button type="button" class="btn btn-light border btn-sm" id="toggleSidebarBtn" aria-label="Toggle Menu">
                        ☰
                    </button>
                    <input type="text" id="quickTableSearch" class="form-control form-control-sm bg-light border-0 rounded-pill px-3"
                        style="max-width: 260px;" placeholder="Cari cepat di tabel...">
                </div>
            </header>

            <main class="container-fluid p-4 flex-grow-1">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h1 class="h6 fw-bold text-uppercase mb-0 tracking-wide">
                        @yield('page-heading', 'Dashboard')
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@yield('breadcrumb', 'Data Buku')</li>
                        </ol>
                    </nav>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-3 text-muted small d-flex flex-wrap justify-content-between gap-2">
                <div>© {{ date('Y') }} Sistem Informasi Perpustakaan</div>
                <div>Universitas Pamulang</div>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');
            const quickSearch = document.getElementById('quickTableSearch');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        sidebar.classList.toggle('show-mobile');
                    } else {
                        sidebar.classList.toggle('collapsed');
                    }
                });
            }

            if (closeBtn && sidebar) {
                closeBtn.addEventListener('click', function () {
                    sidebar.classList.remove('show-mobile');
                });
            }

            if (quickSearch) {
                quickSearch.addEventListener('input', function () {
                    const keyword = this.value.toLowerCase();
                    document.querySelectorAll('#booksDataTable tbody tr.book-row').forEach(function (row) {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(keyword) ? '' : 'none';
                    });
                });
            }
        });
    </script>
</body>
</html>