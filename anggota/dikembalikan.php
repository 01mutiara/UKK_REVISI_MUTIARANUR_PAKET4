<?php
include '../koneksi.php';

$id = $_GET['id'];        // id_transaksi
$id_buku = $_GET['buku']; // id_buku
$tanggal = date('Y-m-d H:i:s');

$query = "UPDATE transaksi 
SET tanggal_kembali='$tanggal', status='dikembalikan' 
WHERE id_transaksi='$id'";

$data = mysqli_query($koneksi,$query);

if($data){
    mysqli_query($koneksi,"UPDATE buku SET status='ada' WHERE id_buku='$id_buku'");
    echo "<script>alert('Buku sudah dikembalikan'); window.location='?halaman=riwayat';</script>";
}else{
    echo "Error: " . mysqli_error($koneksi);
}
?>