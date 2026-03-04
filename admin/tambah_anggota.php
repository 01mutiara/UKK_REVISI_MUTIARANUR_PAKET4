<h4> Tambah Data Anggota</h4>
<form method="post" action="#" class="mt-3">
<input name="nama" type="text" class="form-control mb-2" placeholder="Nama" required>
<input name="username" type="text" class="form-control mb-2" placeholder="Username" required>
<input name="password" type="text" maxlength="4" class="form-control mb-2" placeholder="Password" required>
<input name="kelas" type="text" class="form-control mb-2" placeholder="Kelas" required>
<button name="tombol" type="submit" class="btn btn-primary"> SIMPAN</button>
</form>
<?php
if(isset($_POST['tombol'])){
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$kelas = $_POST['kelas'];
include '../koneksi.php';
$query ="INSERT INTO anggota(nama, username, password, kelas) VALUES ('$nama', '$username', '$password', '$kelas')";
$data = mysqli_query($koneksi, $query);
if($data) {
echo"<script>alert('data tersimpan'); window.location.assign('?halaman=anggota');</script>";
}
}
?>