<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PMS</title>
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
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

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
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

        @media (max-width: 768px) {
            .login-container {
                width: 90%;
                margin: 0;
            }
        }
        .input-group-text {
        background: #fff;
        }
        .input-group-text:hover {
            background: #f0f0f0;
        }
        .bi-eye,
        .bi-eye-slash {
            font-size: 1.2rem;
            color: #6c757d;
        }
        .input-group-text:hover .bi-eye,
        .input-group-text:hover .bi-eye-slash {
            color: #0d6efd;
        }
    </style>
</head>

<body>

 <!-- Back to Home Button (Top-Left) -->
    <a href="{{ route('landing') }}" 
       class="btn btn-outline-light position-fixed top-0 start-0 m-3 px-3 py-2 shadow-sm fw-bold"
       style="z-index: 1050; border-radius: 30px; backdrop-filter: blur(5px); background: rgba(17, 0, 255, 1);">
       <i class="bi bi-arrow-left-circle me-1"></i> Back to Home
    </a>

    @if (session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="login-container">
        <h2>Login</h2>

        <!-- Display general error if any -->
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Field -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="mb-3 position-relative">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input id="password" type="password" 
                        class="form-control @error('password') is-invalid @enderror"
                        name="password" required>
                    <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                        <i class="bi bi-eye-slash" id="toggleIcon"></i>
                    </span>
                </div>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>


            <!-- Remember & Forgot Password -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                        {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember"> Remember Me </label>
                </div>
                <a href="{{ route('password.request') }}">Forgot Password?</a>
            </div>

            <!-- Submit Button -->
            <button type="button" id="loginBtn" class="btn btn-primary w-100">Login</button>

            <!-- Register Link -->
            <!-- <p class="mt-3 text-center">
                Don't have an account? <a href="{{ route('register') }}">Register</a>
            </p> -->
        </form>
    </div>

    <!-- Loader Modal -->
    <div class="loader-modal" id="loaderModal">
        <img src="{{ asset('images/pnp-logo.png') }}" alt="PNP Logo" class="rotating-logo">
        <p class="h5 mb-3">Logging in to your account...</p>
        <button class="btn btn-outline-light" disabled> Please wait </button>
    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

    <script>
        document.getElementById('loginBtn').addEventListener('click', function () {
            const modal = document.getElementById('loaderModal');
            modal.style.display = 'flex';

            // Small delay to show loader animation before submission
            setTimeout(() => {
                document.getElementById('loginForm').submit();
            }, 2000);
        });
    </script>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle icon
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });
    </script>


</body>
</html>
