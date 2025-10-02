<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Gallery</title>

  <meta name="description" content="Marketplace for Bootstrap Admin Dashboards">
  <meta property="og:title" content="Admin Templates - Dashboard Templates">
  <meta property="og:description" content="Marketplace for Bootstrap Admin Dashboards">
  <meta property="og:type" content="Website">
  <link rel="shortcut icon" href="{{ asset('asssets/images/favicon.svg') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/remix/remixicon.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}">
</head>

<body class="login-bg">
  <div class="container">
    <div class="auth-wrapper">
      <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="auth-box">
          <a href="{{ url('/') }}" class="auth-logo mb-4">
           <h1>Contact Page</h1>
          </a>
          <h4 class="mb-4">Login</h4>
          <!-- Email -->
          <div class="mb-3">
            <label class="form-label" for="email">Your email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email"
              value="{{ old('email') }}" required>
            @error('email')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
          <div class="mb-2">
            <label class="form-label" for="password">Your password <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" placeholder="Enter password"
                required>
              <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                <i class="ri-eye-line text-primary"></i>
              </button>
            </div>
            @error('password')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>

          <!-- Session errors -->
          @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
          @endif

          <div class="mb-3 d-grid gap-2">
            <button type="submit" class="btn btn-primary">Login</button>
            <a href="{{ url('/register') }}" class="btn btn-secondary">Not registered? Signup</a>
          </div>
        </div>
      </form>

      <script>
        function togglePassword() {
          const pwd = document.getElementById('password');
          const type = pwd.type === 'password' ? 'text' : 'password';
          pwd.type = type;
        }
      </script>

    </div>
  </div>
</body>

</html>