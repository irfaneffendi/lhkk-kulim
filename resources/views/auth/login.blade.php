<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login | e-LHKK</title>

  <!-- Bootstrap & Animate.css -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a2e0e6ad53.js" crossorigin="anonymous"></script>

  <style>
    body {
      background: url('/adminlte/background.jpeg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
    }

    .login-box {
      max-width: 400px;
      width: 100%;
      background: rgba(255, 255, 255, 0.15); /* semi transparan */
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
      animation: fadeInUp 0.8s ease-in-out;
      position: relative;
      backdrop-filter: blur(12px); /* efek blur seperti kaca */
      -webkit-backdrop-filter: blur(12px); /* Safari support */
      border: 1px solid rgba(255, 255, 255, 0.3); /* sedikit garis putih */
    }

    .login-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      border-radius: 50%;
      position: absolute;
      top: -40px;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2rem;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .form-label {
      font-weight: 600;
      color: white;
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.8);
      border: none;
    }

    .text-primary {
      color: #ffffff !important;
    }

    .text-muted {
      color: #dddddd !important;
    }

    .btn-primary {
      background: linear-gradient(to right, #6a11cb, #2575fc);
      border: none;
    }

    .form-check-label {
      color: white;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="login-box">
    <div class="login-icon">
      <i class="fas fa-user"></i>
    </div>

    <div class="text-center mt-4">
      <h4 class="fw-bold text-primary">Login</h4>
      <p class="text-muted">Silakan login untuk melanjutkan</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Email -->
      <div class="mb-3 mt-3">
        <label for="email" class="form-label">Alamat Email</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label for="password" class="form-label">Kata Sandi</label>
        <input type="password" id="password" name="password" class="form-control" required>
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <!-- Remember Me -->
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
        <label class="form-check-label" for="remember_me">Ingat saya</label>
      </div>

      <!-- Submit -->
      <div class="d-grid mt-4">
        <button type="submit" class="btn btn-primary btn-block">Login</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
