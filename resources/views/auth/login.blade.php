<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f2f5;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
    }
    .form-control {
      border-radius: 10px;
      padding: 10px 20px;
    }
    .form-control:focus {
      border-color: #25D366 !important; /* WhatsApp green */
      box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }
    .btn-signin {
      border-radius: 10px;
      padding: 10px 20px;
      width: 100%;
    }
    .icon-divider {
      position: relative;
      text-align: center;
      margin: 30px 0;
    }
    .icon-divider::before,
    .icon-divider::after {
      content: '';
      position: absolute;
      top: 50%;
      width: 40%;
      height: 1px;
      background: #ccc;
    }
    .icon-divider::before {
      left: 0;
    }
    .icon-divider::after {
      right: 0;
    }
    .icon-divider i {
      background: #fff;
      padding: 0 10px;
      font-size: 24px;
      color: #25D366; /* WhatsApp green */
      z-index: 1;
      position: relative;
    }
  </style>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="login-box">
        <h2 class="fw-bold mb-4 text-center">Login</h2>
        <p class="mb-3  text-center">Whatsapp Chat Feedback</p>

        <div class="icon-divider">
            <i class="fab fa-whatsapp"></i>
        </div>
        <div class="text-center">
            @if(session('error'))
            <span class="text-danger">{{ session('error') }}</span><br><br>
            @endif
        </div>
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="mb-4">
                <input type="text" class="form-control" placeholder="Email" name="email" value="{{ old('email') }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-4">
                <input type="password" class="form-control" placeholder="Password" name="password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button class="btn btn-success btn-signin fw-medium">Sign In</button>
        </form>
    </div>
</body>
</html>
