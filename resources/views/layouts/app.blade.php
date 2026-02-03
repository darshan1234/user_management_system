<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* Full-screen background */
        
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.unsplash.com/photo-1508780709619-79562169bc64?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }

        /* Dark overlay for readability */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        /* Container content should be above overlay */
        .container {
            position: relative;
            z-index: 1;
        }

        /* Navbar */
        .navbar {
            z-index: 2;
            position: relative;
        }

        /* Table adjustments */
        .table th, .table td {
            vertical-align: middle;
        }

        .btn-warning {
            color: #fff;
        }

        /* Flash messages */
        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 4px;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Optional: give table a slight transparency */
        .table-responsive {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* Footer or small elements */
        small, .text-muted {
            color: #f8f9fa !important;
        }

            /* Navbar Brand Styling */
      .navbar-brand {
          font-size: 1.6rem;
          font-weight: 700;
          color: #007bff; /* Bootstrap primary color */
          text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
          transition: all 0.3s ease;
      }

      .navbar-brand:hover {
          color: #0056b3;
          text-decoration: none;
          transform: scale(1.05);
      }

      /* Optional icon inside brand */
      .navbar-brand i {
          font-size: 1.5rem;
          vertical-align: middle;
      }
      
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
       <div>
         <a class="navbar-brand" href="{{ route('users.view.index') }}">User Management</a>
       </div>

        <div class="d-flex ms-auto">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
