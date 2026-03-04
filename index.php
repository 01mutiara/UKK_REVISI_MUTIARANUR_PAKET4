<?php
session_start();

if (isset($_SESSION['id_admin']) || isset($_SESSION['id_anggota'])) {
    header("Location: /admin/dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .navbar {
            border-bottom: 3px solid #0d6efd;
        }

        .navbar-brand {
            letter-spacing: 1px;
        }

        /* Hero */
        .hero {
            padding: 100px 0;
            background: linear-gradient(rgba(13, 110, 253, 0.85), rgba(13, 110, 253, 0.85)),
                url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f');
            background-size: cover;
            background-position: center;
            color: white;
        }

        .hero h1 {
            text-shadow: 0 3px 8px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            opacity: 0.95;
        }

        /* Buttons */
        .btn-light {
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-light:hover {
            background: #e9f1ff;
            color: #0d6efd;
        }

        /* Footer */
        footer {
            background: #0d6efd;
            color: white;
            padding: 18px 0;
            margin-top: 80px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">📚 Perpustakaan Digital</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-light ms-2" href="login_admin.php">Login Admin</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light ms-2" href="login_anggota.php">Login Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light ms-2" href="register.php">Daftar Anggota</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Selamat Datang di Perpustakaan Digital</h1>
            <p class="lead">Mudah meminjam, mengembalikan, dan mengelola buku secara online.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-0">© 2026 Perpustakaan Digital</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>