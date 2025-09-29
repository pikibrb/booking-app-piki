<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Dashboard Booking')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background-color: #343a40;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding-top: 1rem;
            z-index: 1050;
            transition: transform 0.3s ease-in-out;
        }

        /* Sidebar collapsed untuk desktop */
        .sidebar.collapsed {
            transform: translateX(-250px);
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 2rem;
            color: #fff;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: .75rem 1.25rem;
            display: block;
            transition: background 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #495057;
            color: #fff;
        }

        /* Tombol close untuk mobile */
        .close-btn {
            display: none;
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 1.5rem;
            color: #fff;
            cursor: pointer;
            background: transparent;
            border: none;
        }

        /* Content wrapper */
        .content-wrapper {
            margin-left: 250px;
            transition: margin-left 0.3s ease-in-out;
            padding: 1rem;
        }

        .content-wrapper.full {
            margin-left: 0;
        }

        /* Navbar untuk burger */
        .navbar {
            background: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .close-btn {
                display: block;
            }

            .content-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        {{-- Tombol close untuk mobile --}}
        <button class="close-btn" id="sidebarClose">&times;</button>

        <h4>🏟️ Piki Project</h4>
        <a href="{{ route('dashboard') }}" class="{{ request()->is('/') ? 'active' : '' }}">📅 Lihat Jadwal</a>
        <a href="{{ route('jadwal.create') }}" class="{{ request()->is('jadwal/create') ? 'active' : '' }}">➕ Tambah Jadwal</a>
    </div>

    {{-- Konten --}}
    <div class="content-wrapper" id="contentWrapper">
        {{-- Navbar --}}
        <nav class="navbar navbar-light mb-3 px-3">
            <button class="btn btn-outline-secondary" id="sidebarToggle">☰</button>
            <span class="ms-3 fw-bold">@yield('title')</span>
        </nav>

        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const contentWrapper = document.getElementById('contentWrapper');
        const toggleBtn = document.getElementById('sidebarToggle');
        const closeBtn = document.getElementById('sidebarClose');

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                // Untuk mobile
                sidebar.classList.toggle('show');
            } else {
                // Untuk desktop
                sidebar.classList.toggle('collapsed');
                contentWrapper.classList.toggle('full');
            }
        });

        // Tombol close untuk mobile
        closeBtn.addEventListener('click', () => {
            sidebar.classList.remove('show');
        });

        // Tutup sidebar jika layar di-resize dari mobile ke desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });
    </script>

</body>

</html>