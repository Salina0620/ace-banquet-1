<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

   <style>
    :root {
        --navbar-height: 90px;
        --sidebar-width: 250px;
    }

    body {
        margin: 0;
        padding-top: var(--navbar-height);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #F9F6F0; /* soft beige background */
    }

    /* Fixed Navbar */
    nav.navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: var(--navbar-height);
        background-color:rgb(216, 206, 184); /* beige */
        border-bottom: 1px solid #BCA978;
        z-index: 1030;
        display: flex;
        align-items: center;
        padding: 0 1rem;
        color: #5C5134;
        font-weight: bold;
    }

    /* Fixed Sidebar */
    .sidebar {
        position: fixed;
        top: var(--navbar-height);
        left: 0;
        width: var(--sidebar-width);
        height: calc(100vh - var(--navbar-height));
        background-color: #CFBB8B; /* match navbar */
        border-right: 1px solid #BCA978;
        padding: 1rem;
        overflow-y: auto;
        color: #5C5134;
        z-index: 1020;
    }

    .sidebar .nav-link {
        color: #5C5134;
        transition: background-color 0.3s, color 0.3s;
        padding: 10px 15px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        font-weight: 600;
    }

    .sidebar .nav-link:hover {
        background-color: #E8DEC0; /* hover beige */
        color: #3A3120;
        text-decoration: none;
    }

    .sidebar .nav-link.active {
        background-color: #FDF8EF; /* light background for active */
        color: #3A3120;
        font-weight: bold;
        border-left: 4px solid #5C5134;
    }

    /* Main content */
    main.main-content {
        margin-left: var(--sidebar-width);
        padding: 2rem;
        min-height: calc(100vh - var(--navbar-height));
        background-color: #F9F6F0; /* match body background */
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
            border-right: none;
            border-bottom: 1px solid #BCA978;
        }

        main.main-content {
            margin-left: 0;
            padding: 1rem;
        }

        nav.navbar {
            height: auto;
            padding: 0.5rem 1rem;
        }
    }
</style>

    @stack('styles')
</head>
<body>

  {{-- Fixed Navbar --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <!-- Logo + Brand (left) -->
        <a class="navbar-brand fw-bold text-dark d-flex align-items-center" href="{{ route('admin.dashboard') }}">
            <img src="/images/ACE BANQUET LOGO.png" alt="Logo" style="height: 80px; width: 110px;" class="me-2" />
        </a>

        <!-- Spacer to push user menu right -->
        <div class="ms-auto d-flex align-items-center">
            <!-- User Icon with Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="gap: 8px;">
                    <i class="bi bi-person-circle fs-4"></i>
                    <span>{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuButton">
                    <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}">Profile</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>


    {{-- Fixed Sidebar --}}
    <div class="sidebar">
        @include('admin.partials.sidebar')
    </div>

    {{-- Main Content Area --}}
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
