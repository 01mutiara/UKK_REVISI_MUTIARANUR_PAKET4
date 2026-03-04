<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM anggota 
                                 WHERE username='$username' 
                                 AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['id_anggota'] = $data['id_anggota'];
    $_SESSION['nama'] = $data['nama'];
    
    header("Location: anggota/dashboard.php");
}else{
    header(header: "Location: login_anggota.php?pesan=Username atau Password salah");
}
?>