<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PARMU</title>
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url("{{ asset('background/pnp.jpg') }}") no-repeat center center;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            background: #fff;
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
            background: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            text-align: center;
        }

        .spinner-border {
            width: 2.5rem;
            height: 2.5rem;
        }

        /* rotating logo */
        .rotating-logo {
            width: 100px;
            height: 100px;
            animation: spin 2s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .card {
                width: 90%;
            }
        }
        .input-group-text {
        background: #fff;
        }
        .input-group-text:hover {
            background: #000000ff;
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


        body {
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #1e3c72, #2a5298, #00c6ff, #0b1e39);
            background-size: 400% 400%;
            animation: gradientShift 12s ease infinite;
            overflow: hidden;
            text-align: center;
            }

            @keyframes gradientShift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            /* Animated glowing text */
            .animated-text {
                font-size: 2.8rem;
                font-weight: 800;
                background: linear-gradient(90deg, #ff0080, #ff8c00, #40e0d0, #0072ff);
                background-size: 300%;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                animation: colorFlow 6s linear infinite, popIn 1.5s ease forwards;
            }

            @keyframes colorFlow {
                0% { background-position: 0%; }
                100% { background-position: 300%; }
            }

            @keyframes popIn {
                0% { transform: scale(0.9); opacity: 0; }
                100% { transform: scale(1); opacity: 1; }
            }

            /* Subtitle fade in */
            p {
                color: #fff;
                font-size: 1.2rem;
                opacity: 0;
                animation: fadeInUp 1.5s ease forwards 1s;
            }

            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* Button style */
            .btn-custom {
                background: #ffffff;
                color: #0d6efd;
                font-weight: 600;
                border: none;
                padding: 12px 40px;
                font-size: 1.1rem;
                border-radius: 30px;
                transition: all 0.3s ease;
                opacity: 0;
                animation: fadeInUp 1.5s ease forwards 1.8s;
            }

            .btn-custom:hover {
                transform: scale(1.05);
                background: #0d6efd;
                color: white;
                box-shadow: 0 0 20px #0d6efd;
            }

            /* Logo */
            .logo {
                width: 120px;
                margin-bottom: 15px;
                opacity: 0;
                animation: fadeInUp 1.5s ease forwards 0.3s;
            }
    </style>
</head>

<body>
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <a href="#" class="h1"><b></b>Add User</a>
        </div>
        <div class="card-body">
            <p class="login-box-msg" style="color: black;">Register a new membership</p>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 shadow-sm p-3">
                    <strong><i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the following errors:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form id="registerForm" action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Name --}}
                <div class="input-group mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Full Name"
                        value="{{ old('name') }}" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="bi bi-person"></span></div>
                    </div>
                </div>

                {{-- Email --}}
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email"
                        value="{{ old('email') }}" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>
                </div>

                {{-- Gender --}}
                <div class="input-group mb-3">
                    <select name="gender" class="form-control" required>
                        <option value="">-- Select Gender --</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="bi bi-gender-ambiguous"></span></div>
                    </div>
                </div>

                {{-- Date of Birth --}}
                <div class="input-group mb-3">
                    <input type="date" name="dob" class="form-control" value="{{ old('dob') }}" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="bi bi-calendar"></span></div>
                    </div>
                </div>

                {{-- Password --}}
                <div class="input-group mb-3 position-relative">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text" id="togglePassword" style="cursor: pointer;">
                            <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                        </div>
                    </div>
                </div>

                {{-- Confirm Password --}}
                <div class="input-group mb-3 position-relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                        placeholder="Confirm Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text" id="toggleConfirmPassword" style="cursor: pointer;">
                            <i class="bi bi-eye-slash" id="toggleConfirmPasswordIcon"></i>
                        </div>
                    </div>
                </div>


                {{-- Profile Picture --}}
                <div class="mb-3">
                    <label for="profile_picture">Profile Picture</label>
                    <input type="file" name="profile_picture" class="form-control" accept="image/*">
                </div>

                {{-- Submit --}}
                <div class="row justify-content-center">
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary" style="width: 350px;">
                            Register
                        </button>
                    </div>
                </div>



            </form>
        </div>
    </div>

    <!-- LOADER MODAL -->
    <div class="loader-modal" id="loaderModal">
        <img src="{{ asset('images/pnp-logo.png') }}" alt="PNP Logo" class="rotating-logo">
    </div>

    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function (e) {
        const modal = document.getElementById('loaderModal');
        modal.style.display = 'flex';
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 3000);
        });
    </script>

    <script>
        // Password toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('togglePasswordIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            passwordIcon.classList.toggle('bi-eye');
            passwordIcon.classList.toggle('bi-eye-slash');
        });

        // Confirm password toggle
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        const confirmPasswordIcon = document.getElementById('toggleConfirmPasswordIcon');

        toggleConfirmPassword.addEventListener('click', function () {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            confirmPasswordIcon.classList.toggle('bi-eye');
            confirmPasswordIcon.classList.toggle('bi-eye-slash');
        });
    </script>

</body>
</html>
