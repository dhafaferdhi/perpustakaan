<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ITENAS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Figtree', sans-serif;
            background: url("{{ asset('assets/images/login.png') }}") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            color: white;
            text-align: center;
        }
        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .container {
            position: relative;
            z-index: 2;
            padding: 30px;
            border-radius: 10px;
        }
        /* Judul elegan */
        h1 {
            font-family: 'Cinzel', serif;
            font-size: 3.5em;
            margin-bottom: 20px;
            letter-spacing: 3px;
            background: linear-gradient(90deg, #f1c40f, #f39c12, #e67e22);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
            animation: fadeInDown 1s ease-in-out;
        }
        /* Animasi masuk judul */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .links {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }
        .btn-custom {
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            background: linear-gradient(45deg, #2980b9, #6dd5fa);
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #6dd5fa, #2980b9);
        }
        .btn-logout {
            background: linear-gradient(45deg, #e74c3c, #ff7675);
        }
        .btn-logout:hover {
            background: linear-gradient(45deg, #ff7675, #e74c3c);
        }
        .btn-upload {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
        }
        .btn-upload:hover {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
        }
        .btn-admin {
            background: linear-gradient(45deg, #8e44ad, #9b59b6);
        }
        .btn-admin:hover {
            background: linear-gradient(45deg, #9b59b6, #8e44ad);
        }
    </style>
</head>
<body>

    <div class="overlay"></div>

    <div class="container">
        <h1>WELCOME TO LIBRARY</h1>
        <p>Platform pengelolaan Tugas Akhir dan dokumen akademik</p>

        <div class="links">
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-admin">
                        <i class="fa-solid fa-gauge"></i> Admin Dashboard
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn-custom btn-admin">
                        <i class="fa-solid fa-file-lines"></i> Kelola PDF
                    </a>
                @else
                    <a href="{{ route('mahasiswa.dashboard') }}" class="btn-custom">
                        <i class="fa-solid fa-gauge"></i> Dashboard
                    </a>
                    <a href="{{ route('mahasiswa.upload-pdf') }}" class="btn-custom btn-upload">
                        <i class="fa-solid fa-file-arrow-up"></i> Kirim TA PDF
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <a href="{{ route('logout') }}" class="btn-custom btn-logout"
                       onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-custom">
                    <i class="fa-solid fa-right-to-bracket"></i> Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-custom">
                        <i class="fa-solid fa-user-plus"></i> Register Mahasiswa
                    </a>
                @endif
            @endauth
        </div>
    </div>

</body>
</html>
