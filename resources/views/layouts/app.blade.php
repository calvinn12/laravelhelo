<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduFun</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .hero {
      background: url('https://source.unsplash.com/1600x500/?education,technology,students') center/cover no-repeat;
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-shadow: 0 2px 5px rgba(0,0,0,0.6);
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('home') }}">EduFun</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">Home</a></li>

          <!-- Dropdown Category -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
              Category
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('category.show', 1) }}">Data Science</a></li>
              <li><a class="dropdown-item" href="{{ route('category.show', 2) }}">Network Security</a></li>
            </ul>
          </li>

          <!-- Writers -->
          <li class="nav-item"><a href="#" class="nav-link">Writers</a></li>

          <!-- About Us -->
          <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">About Us</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="hero">
    <div class="text-center">
      <h1 class="display-5 fw-bold">Welcome to EduFun</h1>
      <p class="lead">Learn IT disciplines for free — from Data Science to Software Engineering</p>
    </div>
  </div>

  <div class="container mt-5">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

