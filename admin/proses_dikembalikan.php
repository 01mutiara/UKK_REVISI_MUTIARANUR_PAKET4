<?php
$id= $_GET['id'];
$buku = $_GET['buku'];
$tanggal_kembali = date('Y-m-d H:i:s');
include '../koneksi.php';
$data = mysqli_query($koneksi, "UPDATE transaksi SET status='dikembalikan', tanggal_kembali='$tanggal_kembali' WHERE id_transaksi='$id'");
if($data) {
mysqli_query($koneksi, "UPDATE buku SET status='Ada' WHERE id_buku='$buku'");
echo"<script>alert(' Buku Sukses Dikembalikan'); window.location.assign('?halaman=transaksi');</script>";
}
