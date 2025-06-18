<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - {{ config('app.name') }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    :root {
        --primary-color: #5C5134;     /* Brown for buttons, links, etc */
        --navbar-color: #CFBB8B;      /* Beige */
        --body-bg: #FDF8EF;           /* Cream background */
    }

    body {
        background-color: var(--body-bg);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        color: var(--primary-color);
        font-family: 'Open Sans', sans-serif;
    }

    nav.navbar {
        background-color: var(--navbar-color);
        box-shadow: 0 2px 8px rgba(207, 187, 139, 0.5);
    }

    .navbar-nav .nav-link {
        color: var(--primary-color);
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
        color: #000;
        text-decoration: underline;
    }

    .navbar-brand img {
        max-height: 50px;
    }

    main {
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .login-card {
        max-width: 420px;
        width: 100%;
        padding: 2rem;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 8px 30px rgba(207, 187, 139, 0.3);
        border: 3px solid var(--navbar-color);
        color: var(--primary-color);
    }

    h2 {
        color: var(--primary-color);
        font-weight: 700;
    }

    label {
        font-weight: 600;
        color: var(--primary-color);
    }

    .form-control {
        color: var(--primary-color);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(92, 81, 52, 0.25); /* slightly transparent */
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        font-weight: 600;
        transition: background-color 0.3s ease;
        color: #fff;
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: #4a402c;
        border-color: #3a3123;
    }

    a.small {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    a.small:hover {
        color: #3a3123;
        text-decoration: underline;
    }
</style>



</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="images/ace-logo.png" alt="Ace Bouquet Logo" class="img-fluid m-0 p-0">
            </a>

            <!-- Toggler for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3 fw-normal"
                    style="font-size: 20px; font-family: 'Open Sans', sans-serif;">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('about-us') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="login-card">
            <h2 class="mb-4 text-center">Login to Ace Admin</h2>

            <form method="POST" action="{{ route('admin/login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>

                @if (Route::has('password.request'))
                    <div class="mt-3 text-center">
                        <a href="{{ route('password.request') }}" class="small">Forgot Your Password?</a>
                    </div>
                @endif
            </form>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
