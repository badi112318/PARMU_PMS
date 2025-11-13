<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - PARMU</title>
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url("{{ asset('background/bppo_picture.jpg') }}") no-repeat center center;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
            margin-right: 50px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .form-control {
            border-radius: 8px;
        }

        .btn-primary {
            border-radius: 8px;
        }

        /* Loader modal styling */
        .loader-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            text-align: center;
        }

        .rotating-logo {
            width: 100px;
            height: 100px;
            animation: spin 2s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body class="hold-transition">

<a href="{{ route('login') }}" 
       class="btn btn-outline-light position-fixed top-0 start-0 m-3 px-3 py-2 shadow-sm fw-bold"
       style="z-index: 1050; border-radius: 30px; backdrop-filter: blur(5px); background: rgba(17, 0, 255, 1);">
       <i class="bi bi-arrow-left-circle me-1"></i> Back to Login
    </a>

    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <a href="#" class="h1"><b>PARMU</b> Reset</a>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Forgot your password? No problem.</p>
                <p class="text-muted">Enter your email address and we will send you a password reset link.</p>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                {{-- Error messages --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="forgotForm" method="POST" action="{{ route('password.email') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email"
                            value="{{ old('email') }}" required autofocus>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="row">
                        <div class="col-12">
                            <button type="button" id="sendBtn" class="btn btn-primary btn-block">
                                Send Password Reset Link
                            </button>
                        </div>
                    </div>
                </form>

                <p class="mt-3 mb-1">
                    <a href="{{ route('login') }}">Back to Login</a>
                </p>
            </div>
        </div>
    </div>

    <!-- LOADER MODAL -->
    <div class="loader-modal" id="loaderModal">
        <img src="{{ asset('images/pnp-logo.png') }}" alt="PNP Logo" class="rotating-logo">
        <p class="h5 mb-3">Sending password reset link...</p>
        <button class="btn btn-outline-light" disabled> Please wait </button>
    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

    <script>
        document.getElementById('sendBtn').addEventListener('click', function () {
            // Show loader modal
            const modal = document.getElementById('loaderModal');
            modal.style.display = 'flex';

            // Submit the form after a short delay (simulate loading)
            setTimeout(() => {
                document.getElementById('forgotForm').submit();
            }, 2000);
        });
    </script>

</body>

</html>
