<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM admin 
                                 WHERE username='$username' 
                                 AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){
    $_SESSION['id_admin'] = $data['id_admin'];
    $_SESSION['nama_admin'] = $data['nama_admin'];
    
    header("Location: ./admin/dashboard.php");
    exit;
}else{
    header(header: "Location: login_admin.php?pesan=Username atau Password salah");
}
?>