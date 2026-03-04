<?php
session_start();
if (empty($_SESSION['id_admin'])) {
    header("Location:../login_admin.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin | Perpustakaan Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(120deg,#eef2f7,#f8fbff);
    font-family:'Segoe UI',Tahoma;
}

/* NAVBAR */
.navbar{
    background:linear-gradient(90deg,#0d6efd,#0dcaf0);
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}
.navbar-brand{
    font-size:1.3rem;
}

/* WELCOME BOX */
.welcome-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 5px 18px rgba(0,0,0,.06);
}

/* DASHBOARD CARD */
.card-dashboard{
    border:none;
    border-radius:18px;
    transition:.3s;
    position:relative;
    overflow:hidden;
}
.card-dashboard:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,.15);
}

/* ICON */
.icon{
    font-size:40px;
    opacity:.25;
}

/* TEXT */
.card-dashboard h5{
    font-weight:600;
}
.card-dashboard p{
    opacity:.9;
}

/* LINK */
a{text-decoration:none;}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="dashboard.php">
📚 Perpustakaan Digital
</a>

<div class="ms-auto">
<span class="text-white me-3">
<i class="fas fa-user"></i> Admin
</span>
<a href="logout.php" class="btn btn-light btn-sm">
Logout
</a>
</div>
</div>
</nav>

<div class="container mt-4">

<?php
$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : "";

if (file_exists($halaman . ".php")) {
    include $halaman . ".php";
} else {
?>

<!-- WELCOME -->
<div class="welcome-box mb-4">
<h4 class="fw-bold">Selamat Datang 👋</h4>
<p class="text-muted mb-0">
Sistem Perpustakaan Digital membantu pengelolaan buku, anggota,
dan transaksi peminjaman secara cepat dan terorganisir.
</p>
</div>

<!-- MENU DASHBOARD -->
<div class="row g-4">

<div class="col-md-4">
<a href="?halaman=buku">
<div class="card card-dashboard bg-primary text-white p-4">
<div class="d-flex justify-content-between align-items-center">
<div>
<h5>Data Buku</h5>
<p class="mb-0">Kelola koleksi buku</p>
</div>
<div class="icon">
<i class="fas fa-book"></i>
</div>
</div>
</div>
</a>
</div>

<div class="col-md-4">
<a href="?halaman=anggota">
<div class="card card-dashboard bg-success text-white p-4">
<div class="d-flex justify-content-between align-items-center">
<div>
<h5>Data Anggota</h5>
<p class="mb-0">Kelola anggota</p>
</div>
<div class="icon">
<i class="fas fa-users"></i>
</div>
</div>
</div>
</a>
</div>

<div class="col-md-4">
<a href="?halaman=transaksi">
<div class="card card-dashboard bg-warning text-white p-4">
<div class="d-flex justify-content-between align-items-center">
<div>
<h5>Peminjaman</h5>
<p class="mb-0">Transaksi buku</p>
</div>
<div class="icon">
<i class="fas fa-exchange-alt"></i>
</div>
</div>
</div>
</a>
</div>

</div>

<?php } ?>

</div>
</body>
</html>