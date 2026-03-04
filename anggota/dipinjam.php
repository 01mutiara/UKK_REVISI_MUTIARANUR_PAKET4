<?php
include '../koneksi.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$id = $_GET['id'];
$id_anggota = $_SESSION['id_anggota'];

$tanggal = date('Y-m-d H:i:s');
$tanggal_kembali = date('Y-m-d H:i:s');

$query = "INSERT INTO transaksi
(id_anggota,id_buku,tanggal_pinjam,tanggal_kembali,status)
VALUES
('$id_anggota','$id','$tanggal','$tanggal_kembali','dipinjam')";

$data = mysqli_query($koneksi,$query);

if($data){
    // GANTI nilai status sesuai tipe kolom di tabel buku
    mysqli_query($koneksi,"UPDATE buku SET status='Ada' WHERE id_buku='$id'");
    echo "<script>alert('Buku sudah dipinjam'); window.location.assign('dashboard.php');</script>";
}else{
    echo "Gagal: " . mysqli_error($koneksi);
}
?>