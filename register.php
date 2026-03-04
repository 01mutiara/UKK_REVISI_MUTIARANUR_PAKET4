<?php
if(isset($_POST['tombol'])){
    include 'koneksi.php';

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $kelas = $_POST['kelas'];

    $query = "INSERT INTO anggota (nama, username, password, kelas) 
              VALUES ('$nama', '$username', '$password', '$kelas')";

    $data = mysqli_query($koneksi, $query);

    if($data) {
        session_start();
        $_SESSION['id_anggota'] = mysqli_insert_id($koneksi);
        $_SESSION['username'] = $username;
        $_SESSION['nama'] = $nama;

        echo "<script>alert('Pendaftaran Berhasil');
              window.location.assign('index.php');</script>";
    } else {
        echo "<script>alert('Pendaftaran Gagal');
              window.location.assign('index.php');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pendaftaran Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
    background: linear-gradient(135deg, #0d6efd, #6ea8fe);
}

.register-box {
    background-color: #0d6efd;
    color: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
}

.form-control {
    border-radius: 12px;
}

.btn-daftar {
    background-color: #0b5ed7;
    border: none;
    border-radius: 12px;
    transition: 0.3s;
    color: white;
}

.btn-daftar:hover {
    background-color: #0a58ca;
}

a {
    color: #cfe2ff;
    font-size: 14px;
}

a:hover {
    color: white;
}
</style>
</head>

<body>

<div class="vh-100 row justify-content-center align-items-center">
    <form method="post" class="col-md-4 p-4 register-box">

        <h4 class="text-center mb-4">Pendaftaran Anggota</h4>

        <input name="nama" type="text" class="form-control mb-3" placeholder="Nama Anggota" required>
        <input name="username" type="text" class="form-control mb-3" placeholder="Username" required>
        <input name="password" type="password" class="form-control mb-3" placeholder="Password" required>
        <input name="kelas" type="text" class="form-control mb-3" placeholder="Kelas" required>

        <button type="submit" name="tombol" class="btn btn-daftar w-100 mb-3 text-white">
            Daftar
        </button> 

       
    </form>
</div>

</body>
</html>
