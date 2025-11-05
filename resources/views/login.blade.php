<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ancizar+Serif:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    {{-- Font Awesome untuk ikon input --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="{{ asset('img/barnik_akbar.jpg') }}">
    <title>@yield('title', 'Login')</title>
    <style>
        body {
            font-family: "Ancizar Serif", serif;
            background-image: url("{{ asset('img/bg_login.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            margin: 0;
            display: flex; /* Menggunakan flexbox untuk centerting vertikal */
            justify-content: center; /* Centering horizontal */
            align-items: center; /* Centering vertikal */
        }

        .login-container {
            max-width: 400px;
            /* margin-top: 20vh; <= Hapus ini karena sudah dicenter oleh flexbox */
            padding: 2rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            border-radius: 8px;
            background-color: #d1b4a0; /* Warna latar belakang kontainer sesuai gambar */
            color: #4a342a; /* Warna teks untuk kontainer */
            width: 100%; /* Memastikan max-width bekerja dengan baik */
        }

        .login-logo {
            width: 150px; /* Sesuaikan ukuran logo */
            margin-bottom: 1.5rem;
        }

        .form-control-custom {
            background-color: #f7f1eb; /* Warna background input */
            border: 1px solid #c9a78d; /* Warna border input */
            color: #4a342a; /* Warna teks input */
            border-radius: 25px; /* Border radius input */
            padding-left: 3.5rem; /* Ruang untuk ikon */
            height: 50px; /* Tinggi input */
        }

        .form-control-custom::placeholder {
            color: #8b7360; /* Warna placeholder */
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 1rem;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #8b7360; /* Warna ikon */
            font-size: 1.2rem;
            z-index: 5;
        }
        
        /* Gaya untuk teks label Username/Password agar tidak muncul */
        .form-label {
            display: none; /* Menyembunyikan label, karena placeholder akan menggantikannya */
        }

        .btn-custom-login {
            background-color: #f7f1eb; /* Warna background tombol login */
            border: 1px solid #c9a78d;
            color: #4a342a; /* Warna teks tombol */
            font-weight: bold;
            border-radius: 25px; /* Border radius tombol */
            padding: 0.75rem 1.5rem;
            font-size: 1.2rem;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-custom-login:hover {
            background-color: #fff;
            color: #4a342a;
            border-color: #8b7360;
            transform: translateY(-2px);
        }

        .btn-custom-login:active {
            transform: translateY(0);
        }

        /* Override Bootstrap validation feedback color */
        .invalid-feedback {
            color: #ffcccc; /* Warna error yang lebih sesuai dengan tema */
        }

    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 login-container">
                <div class="text-center mb-4">
                    {{-- Logo "ba_nobg.png" --}}
                    <img src="{{ asset('img/ba_nobg.png') }}" alt="Barnik Akbar Logo" class="img-fluid login-logo">
                    {{-- Hapus teks "Barnik Akbar" di sini jika sudah ada di logo --}}
                </div>
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    {{-- Input Username --}}
                    <div class="input-group-custom mb-3">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control form-control-custom @error('username') is-invalid @enderror"
                            id="username" name="username" value="{{ old('username') }}" placeholder="Username" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- Input Password --}}
                    <div class="input-group-custom mb-4"> {{-- mb-4 untuk jarak ke tombol login --}}
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control form-control-custom @error('password') is-invalid @enderror"
                            id="password" name="password" placeholder="Password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    {{-- Tombol Login --}}
                    <button type="submit" class="btn btn-custom-login w-100">Login</button>
                </form>
            </div>
        </div>
    </div>

    @if (session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "{{ session('error') }}", 
            });
        </script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>