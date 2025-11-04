<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Dashboard - Sistem Distribusi Barang')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('logo-kabupaten.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('logo-kabupaten.png') }}" type="image/png">

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        body {
            background-color: #fff;
            font-family: Arial, sans-serif;
        }

        /* === NAVBAR === */
        .navbar-custom {
            background-color: #2EC5EB;
            padding: 10px 20px;
        }

        .logo-kabupaten {
            height: 50px;
            margin-right: 15px;
        }

        .navbar-title {
            font-size: 20px;
            font-weight: bold;
            line-height: 1.2;
            color: black;
        }

        .navbar-custom .nav-link {
            color: white !important;
            font-weight: bold;
            transition: 0.2s;
        }

        .navbar-custom .nav-link:hover {
            color: #dffbff !important;
            transform: translateY(-1px);
        }

        .navbar-nav {
            gap: 15px;
        }

        .btn-logout {
            background-color: #e74c3c;
            border: none;
            font-weight: bold;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background-color: #c0392b;
            transform: translateY(-1px);
        }

        .profile-img {
            height: 38px;
            width: 38px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid white;
            transition: 0.2s;
        }

        .profile-img:hover {
            transform: scale(1.1);
        }

        /* === CONTENT === */
        .main-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            color: #333;
        }

        /* === FOOTER === */
        footer.footer {
            background-color: #2EC5EB;
            color: white;
            padding: 20px 10px;
        }

        footer.footer a {
            color: white;
            text-decoration: none;
        }

        footer.footer a:hover {
            text-decoration: underline;
        }
    </style>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <!-- Logo & Title -->
            <div class="d-flex align-items-center">
                <img src="{{ asset('logo-kabupaten.png') }}" alt="Logo" class="logo-kabupaten">
                <div class="navbar-title">
                    <div>Dinas Komunikasi dan Informatika</div>
                    <div>Kabupaten Jombang</div>
                </div>
            </div>

            <!-- Toggle (for mobile) -->
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Beranda</a></li>

                    @if(Auth::user() && Auth::user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('persetujuan.index') }}">Persetujuan</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('pengajuan.create') }}">Pengajuan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pengajuan.status') }}">Status Pengajuan</a></li>
                    @endif

                    <!-- Logout Button -->
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn-logout">Keluar</button>
                        </form>
                    </li>

                    <!-- Profile -->
                    <li class="nav-item">
                        <a href="{{ route('profile') }}" class="d-flex align-items-center ms-2">
                            <img src="{{ asset('profile-user.png') }}" alt="Profil" class="profile-img">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container mt-5">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer class="footer mt-5">
        <div class="container-fluid text-end">
            <div class="d-flex justify-content-end align-items-center mb-2" style="gap:10px;">
                <img src="{{ asset('logo-kabupaten.png') }}" alt="Logo Diskominfo" style="height:50px;">
                <div style="font-weight:bold; text-align:left;">
                    Dinas Komunikasi dan Informatika
                    <br>Kabupaten Jombang
                </div>
            </div>

            <p class="mb-1">Jl. Wachid Hasyim No 137 Jombang
                <br>Jawa Timur, Indonesia - 61411</p>

            <p class="mb-1">Email:
                <a href="mailto:diskominfo@jombangkab.go.id" class="text-white">diskominfo@jombangkab.go.id</a>
            </p>

            <p class="mb-1">Telepon: (0321) 861292</p>

            <div class="mb-1" style="font-size:22px;">
                <a href="https://instagram.com" target="_blank" class="text-white me-2">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://youtube.com" target="_blank" class="text-white">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>

            <p class="mb-0 text-start mt-2">© 2025 KOMINFO JOMBANG. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>
        