<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ secure_asset('css/auth.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="form-section">
            <img src="{{ asset('images/socio_blast.png') }}" alt="Logo" class="logo">
            <h1>Get Started</h1>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('register.action') }}" method="POST">
                @csrf
                <label for="name">Name</label>
                <input class="mb-3" type="name" id="name" name="name" placeholder="Enter your name" autocomplete="one-time-code">

                <label for="email">Email<span style="font-weight: bold; color: #0E473B">*</span></label>
                <input class="mb-3" type="email" id="email" name="email" placeholder="Enter your email address" required autocomplete="one-time-code">

                <label for="password">Password<span style="font-weight: bold; color: #0E473B">*</span></label>
                <div class="input-group mb-3">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="one-time-code">
                    <span class="input-group-text" id="password-icon-toggle">
                        <button type="button" class="btn-eye" onclick="togglePasswordVisibility('password')">
                            <i class="bi bi-eye-slash" id="password-icon"></i>
                        </button>
                    </span>
                </div>

                <button type="submit" class="btn">Sign up</button>
            </form>
            <p class="login-prompt">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </p>
        </div>
        <div class="image-section">
            <img src="{{ secure_asset('images/register.png') }}" alt="Welcome Illustration">
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(id) {
            var passwordField = document.getElementById(id);
            var icon = document.getElementById(id + '-icon');
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                passwordField.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>
</body>
</html>
