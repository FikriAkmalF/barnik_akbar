<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/png" href="{{ asset('img/barnik_akbar.jpg') }}">

    <title>Barnik Akbar</title>

    <style>
        body {
            background-image: url('{{ asset("img/ba_bg.png") }}');
            background-size: 100%;
            background-repeat: no-repeat;
            background-position: center 80%;
            background-attachment: fixed;
            /* background-color: #d9d9d9; */
        }
    </style>
</head>

<body>
    @extends('layout.navbar')

            {{-- x<p>Selamat datang di halaman Dashboard, {{ Auth::user()->username ?? 'Admin' }}!</p> --}}
    </div>
    @section('content')
        {{-- <h1>Home / Dashboard</h1>
        <p>Selamat datang di halaman Dashboard!</p> --}}
    @endsection
</body>
</html>