<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Login - Perpustakaan</title>
    <link href='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css' rel='stylesheet'>
    <script type='text/javascript' src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js'></script>
    
    <style>
        body {
            color: #fff;
            overflow-x: hidden;
            height: 100%;
            margin-top: 50px;
            background-color: #B0BEC5;
            background-repeat: no-repeat;
        }

        .card0 {
            box-shadow: 0px 4px 8px 0px #757575;
            border-radius: 8px;
            background: white;
            color: black;
        }

        .card2 {
            margin: 0px 40px;
        }

        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .logo {
            width: 400px;
            height: auto;
        }

        .btn-blue {
            background-color: #1A237E;
            color: #fff;
            border-radius: 5px;
            padding: 8px 0; 
            font-weight: 500; 
            width: 100%;
            transition: all 0.3s ease-in-out;
        }

        .btn-blue:hover {
            background-color: #000;
            transform: scale(1.02); 
            cursor: pointer;
        }

      
        .btn-home {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color:rgb(0, 0, 0);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-home:hover {
            background-color:rgb(21, 22, 21);
            text-decoration: none;
        }

        @media screen and (max-width: 991px) {
            .logo {
                width: 200px;
            }

            .card2 {
                border-top: 1px solid #EEEEEE !important;
                margin: 0px 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Home -->
    <a href="http://127.0.0.1:8000/" class="btn-home"><i class="fa fa-home"></i> Home</a>

    <div class="container-fluid px-1 px-md-5 px-lg-1 px-xl-5 py-5 mx-auto">
        <div class="card card0 border-0">
            <div class="row d-flex">
                <div class="col-lg-6 d-flex align-items-center justify-content-center">
                    <div class="logo-container">
                        <img src="{{ asset('assets/images/logo.png') }}" class="logo">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card2 card border-0 px-4 py-5">
                        <div class="row px-3">
                            <h3 class="mb-3 fw-bold">Sign in</h3>
                        </div>
                        <hr>

                        <!-- Form Login -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf <!-- CSRF Token untuk Laravel -->

                            <div class="form-group">
                                <label for="email" class="font-weight-bold">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>

                            <div class="form-group">
                                <label for="password" class="font-weight-bold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>

                            <div class="row d-flex align-items-center justify-content-between px-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="chk1" name="remember">
                                    <label class="form-check-label text-muted" for="chk1">Remember me</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="text-primary fw-bold">Forgot Password?</a>
                            </div>

                            <div class="row mb-3 px-3">
                                <button type="submit" class="btn btn-blue">Login</button>
                            </div>
                        </form>

                        <div class="row px-3">
                            <small class="text-muted">
                                Don't have an account? <a href="{{ route('register') }}" class="text-danger fw-bold">Register</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type='text/javascript' src='https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js'></script>
</body>
</html>
