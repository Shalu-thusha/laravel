<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
  />
  <title>Student Management System</title>

  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: #f7f9fc;
    }

    /* Navbar */
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 10;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      background: linear-gradient(90deg, #007bff, #6610f2);
    }

    .navbar-brand h4 {
      color: white;
      margin: 0;
      font-weight: 600;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 56px;
      left: 0;
      width: 230px;
      height: calc(100% - 56px);
      background: white;
      border-right: 1px solid #e0e0e0;
      box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
      overflow-y: auto;
      padding-top: 10px;
      transition: all 0.3s ease;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      color: #333;
      padding: 12px 20px;
      text-decoration: none;
      font-weight: 500;
      border-left: 3px solid transparent;
      transition: all 0.3s ease;
    }

    .sidebar a i {
      margin-right: 10px;
      font-size: 18px;
    }

    .sidebar a:hover {
      background-color: #007bff;
      color: white;
      border-left: 3px solid #0056b3;
      transform: translateX(3px);
    }

    .sidebar a.active {
      background-color: #6610f2;
      color: white;
      border-left: 3px solid #5a0ecf;
    }

    /* Content */
    .content {
      margin-left: 250px;
      margin-top: 70px;
      padding: 25px;
      transition: margin 0.3s ease;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-4px);
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
        margin-top: 100px;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><h4>🎓 Student Management System</h4></a>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- <a class="active" href="#"><i class="bi bi-house-door"></i> Home</a> -->
     <a href="{{ url('/') }}"><i class="bi bi-person-fill"></i> Dashboard</a>
    <a href="{{ url('/students') }}"><i class="bi bi-person-fill"></i> Students</a>
    <a href="{{ url('/teachers') }}"><i class="bi bi-person-badge"></i> Teachers</a>
    <a href="{{ url('/courses') }}"><i class="bi bi-book"></i> Courses</a>
    <a href="{{ url('/batches') }}"><i class="bi bi-collection"></i> Batches</a>
    <a href="{{ url('/enrollments') }}"><i class="bi bi-clipboard-check"></i> Enrollments</a>
    <a href="{{ url('/payments') }}"><i class="bi bi-cash-stack"></i> Payments</a>
  </div>

  <!-- Content -->
  <div class="content">
    @yield('content')
  </div>

  <script>
    const links = document.querySelectorAll('.sidebar a');
    links.forEach(link => {
      link.addEventListener('click', function () {
        links.forEach(a => a.classList.remove('active'));
        this.classList.add('active');
      });
    });
  </script>

</body>
</html>
