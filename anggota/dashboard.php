<?php
include '../koneksi.php';
session_start();
if (empty($_SESSION['id_anggota'])) {
header("Location:../login_anggota.php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Halaman Anggota</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(120deg,#eef2f7,#f8fbff);
    font-family:'Segoe UI',Tahoma;
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#0d6efd,#0dcaf0);
    padding:18px;
    border-radius:12px;
    color:white;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
    margin-bottom:20px;
}

/* BUTTON NAV */
.nav-btn a{
    border-radius:8px;
    margin-right:5px;
}

/* CARD BUKU */
.card{
    border:none;
    border-radius:14px;
    transition:.3s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 25px rgba(0,0,0,.1);
}

/* TABLE */
.table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}
.table th{
    background:#0d6efd;
    color:white;
}

/* FORM */
.form-control{
    border-radius:8px;
}

/* BADGE */
.badge{
    font-size:.85rem;
    padding:6px 10px;
}

/* TITLE */
h4{
    font-weight:600;
}

/* SEARCH BOX */
.search-box{
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.05);
}
</style>
</head>

<body>
<div class="container mt-4 mb-4">

<div class="header d-flex justify-content-between align-items-center">
<div>
<h4 class="mb-0">📚 Halaman Anggota</h4>
<small>Selamat datang <?= $_SESSION['nama']; ?></small>
</div>
<div class="nav-btn">
<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="?halaman=Riwayat" class="btn btn-warning btn-sm text-white">Riwayat</a>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</div>

<?php
$halaman = isset($_GET['halaman']) ? $_GET['halaman']:'';

if (file_exists($halaman . ".php")) {
include $halaman . ".php";
} else { ?>

<div class="search-box mb-4">
<form action="?halaman=pencarian" method="post">
<label class="text-muted">Cari Judul Buku</label>
<input type="text" name="kunci" class="form-control mb-2" required placeholder="Masukan Judul Buku">
<button type="submit" class="btn btn-primary w-100">Cari Buku</button>
</form>
</div>

<hr>

<h4>📖 Daftar Buku yang Dipinjam</h4>
<table class="table table-hover mt-3">
<tr>
<td>No</td>
<td>Judul Buku</td>
<td>Tanggal Pinjam</td>
<td>Tanggal Kembali</td>
</tr>

<?php 
$no = 1;
$query = "SELECT * FROM transaksi,buku 
WHERE buku.id_buku=transaksi.id_buku 
AND transaksi.id_anggota=$_SESSION[id_anggota] 
AND transaksi.status='dipinjam'";

$data = mysqli_query($koneksi,$query);

foreach($data as $dipinjam){ ?>
<tr>
<td><?= $no++; ?></td>
<td><?= $dipinjam['judul']; ?></td>
<td><?= $dipinjam['tanggal_pinjam']; ?></td>
<td>
<a class="btn btn-success btn-sm"
href="?halaman=dikembalikan&id=<?= $dipinjam['id_transaksi'] ?>&buku=<?= $dipinjam['id_buku'] ?>"
onclick="return confirm('Buku Dikembalikan <?= $dipinjam['judul'] ?> ?')">
Pengembalian
</a>
</td>
</tr>
<?php } ?>
</table>

<hr>

<h4>📚 Daftar Buku</h4>
<div class="row mt-3">
<?php
$data_buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");

foreach($data_buku as $buku) {
?>
<div class="col-md-3 mb-4">
<div class="card p-3 h-100">

<h5 class="fw-bold"><?= $buku['judul'] ?></h5>

<p class="mb-1"><strong>Pengarang:</strong><br><?= $buku['pengarang'] ?></p>
<p class="mb-2"><strong>Penerbit:</strong><br><?= $buku['penerbit'] ?></p>

<?php if(strtolower($buku['status'])=="ada"){ ?>
<span class="badge bg-success mb-2">Ada</span>
<a href="?halaman=dipinjam&id=<?= $buku['id_buku'] ?>" 
class="btn btn-primary btn-sm w-100"
onclick="return confirm('Peminjaman Buku <?= $buku['judul'] ?> ?')">
Pinjam Buku
</a>
<?php }else{ ?>
<span class="badge bg-danger mb-2">Tidak Ada</span>
<button class="btn btn-secondary btn-sm w-100" disabled>Dipinjam</button>
<?php } ?>

</div>
</div>
<?php } ?>
</div>

<?php } ?>

</div>
</body>
</html>