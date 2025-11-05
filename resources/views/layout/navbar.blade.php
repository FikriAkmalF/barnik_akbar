<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('img/barnik_akbar.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <title>@yield('title', 'Barnik Akbar')</title>

</head>

<body>

<nav class="navbar navbar-expand-lg shadow fixed-top" style="background-color: #f2e9e1;">
    <div class="container-fluid">
        {{-- Logo di kiri --}}
        <img src="{{ asset('img/barnik_akbar.jpg') }}" alt="Logo Toko" style="width: 50px; margin-right: 10px;">

        {{-- Tombol Toggler untuk tampilan mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Konten Navbar: menu di tengah, nama/logout di kanan --}}
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
            {{-- Item menu di tengah --}}
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link @if (Request::is('/dashboard')) active @endif" aria-current="page"
                        href="/dashboard">Home</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link @if (Request::is('tambah_data')) active @endif" href="/tambah_data">Tambah Data</a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link @if (Request::is('list-data')) active @endif" href="/list-data">List Data</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if (Request::is('perhitungan')) active @endif" href="/perhitungan">Perhitungan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if (Request::is('chatbot')) active @endif" href="/chatbot">Chatbot</a>
                </li>
            </ul>

            {{-- Nama "Barnik Akbar" dan Tombol Logout di kanan --}}
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3" style="color: #8b7360;">
                    Barnik Akbar
                </span>

                {{-- Form untuk tombol Logout --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="background-color: #d8c3b4; color: #494949;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

    {{-- Ini adalah tempat konten spesifik halaman akan dimasukkan --}}
    @yield('content')


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>