<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Full Background with Navbar</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    /* Ensure html and body take full viewport */
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      width: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Full background image on body */
    body {
      background: url('https://images.unsplash.com/photo-1508780709619-79562169bc64?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
      background-size: cover;
      position: relative;
      min-height: 100vh;
      width: 100vw;
      overflow-x: hidden;
    }

    /* Dark overlay for readability */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 0;
    }

    /* Navbar always on top, above overlay */
    .navbar {
      position: relative;
      z-index: 10;
      background-color: rgba(255, 255, 255, 0.85); /* translucent white */
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    /* Container content above overlay */
    .container {
      position: relative;
      z-index: 10;
      margin-top: 2rem;
    }

    /* Navbar brand styling */
    .navbar-brand {
      font-weight: 700;
      font-size: 1.8rem;
      color: #007bff;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }

    .navbar-brand:hover {
      color: #0056b3;
      text-decoration: none;
      transform: scale(1.05);
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">User Management</a>

      <div class="d-flex ms-auto">
        <button class="btn btn-outline-danger">Logout</button>
      </div>
    </div>
  </nav>

  <div class="container">
    <h1 class="text-white">Welcome to User Management</h1>
    <!-- Your content here -->
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
