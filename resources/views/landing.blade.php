<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    html, body {
      height: 100%;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      background-image: url('{{ asset("background/bppo_picture.jpg") }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      position: relative;
      overflow: hidden;
      background-color: #010101ff;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 0;
      background-size: 400% 400%;
      animation: gradientShift 12s ease infinite;
      backdrop-filter: none;
      pointer-events: none;
    }

    @keyframes gradientShift {
      0%   { background-position: 0% 50%; }
      50%  { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .logo {
      width: 120px;
      margin-bottom: 15px;
      opacity: 0;
      animation: fadeInUp 1.2s ease forwards 0.3s;
    }

    .animated-text {
      font-size: 2.8rem;
      font-weight: 800;
      background: linear-gradient(90deg, #ff0080, #ff8c00, #40e0d0, #0072ff);
      background-size: 300%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: colorFlow 6s linear infinite, popIn 1.5s ease forwards;
      margin: 0;
    }

    @keyframes colorFlow {
      0% { background-position: 0%; }
      100% { background-position: 300%; }
    }

    @keyframes popIn {
      0% { transform: scale(0.95); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* 👇 Customized "Personnel Management System" text with stroke */
    p.subtitle {
      font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
      font-size: 2.8rem; /* larger font size */
      color: #ffffff;
      font-weight: bold;
      letter-spacing: 1px;
      opacity: 0;
      animation: fadeInUp 1.2s ease forwards 0.9s;
      margin-top: .75rem;
      margin-bottom: 1.5rem;
      text-transform: uppercase;
      -webkit-text-stroke: 2px #000000; /* 👈 black stroke around text */
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
    }

    .btn-custom {
      background: rgba(255,255,255,0.95);
      color: #0d6efd;
      font-weight: 600;
      border: none;
      padding: 12px 40px;
      font-size: 1.05rem;
      border-radius: 30px;
      transition: all 0.25s ease;
      opacity: 0;
      animation: fadeInUp 1.2s ease forwards 1.4s;
    }

    .btn-custom:hover {
      transform: translateY(-2px) scale(1.03);
      background: #0d6efd;
      color: white;
      box-shadow: 0 10px 30px rgba(13,110,253,0.18);
    }

    @media (max-width:600px) {
      .animated-text { font-size: 1.6rem; padding: 0 1rem; }
      .logo { width: 86px; }
      p.subtitle { font-size: 1.6rem; -webkit-text-stroke: 3px #000; }
    }
  </style>
</head>
<body>

  <img src="{{ asset('images/logo.png') }}" alt="PCC Logo" class="logo">
  <h1 class="animated-text">Bukidnon Provincial Police Office</h1>
  <p class="subtitle">Personnel Management System</p>
  <a href="{{ route('login') }}" class="btn btn-custom mt-3">Go to Login</a>

</body>
</html>
