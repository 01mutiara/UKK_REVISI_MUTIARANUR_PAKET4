<?php
include '../koneksi.php';
$id = $_GET['id'];
$query_buku = mysqli_query($koneksi,"SELECT * FROM buku WHERE id_buku='$id'");
$data_buku = mysqli_fetch_array($query_buku);
?>
<h4> Edit Data Buku</h4>
<form method="post" action="#" class="mt-3">
<input value="<?= $data_buku['judul'] ?>" name="judul" type="text" class="form-control mb-2" placeholder="Judul" required> 
<input value="<?= $data_buku['pengarang'] ?>" name="pengarang" type="text" class="form-control mb-2" placeholder="Pengarang" required> 
<input value="<?= $data_buku['penerbit'] ?>" name="penerbit" type="text" class="form-control mb-2" placeholder="Penerbit" required> 
<input value="<?= $data_buku['tahun'] ?>" name="tahun" type="number" class="form-control mb-2" placeholder="Tahun" required> 
<button name="tombol" type="submit" class="btn btn-primary"> SIMPAN</button>
</form>
<?php
if(isset($_POST['tombol'])){
$judul= $_POST['judul'];
$pengarang= $_POST['pengarang'];
$penerbit= $_POST['penerbit'];
$tahun= $_POST['tahun'];
$status = "tersedia";
include '../koneksi.php';
$query = "UPDATE buku SET judul='$judul', pengarang='$pengarang', penerbit='$penerbit', tahun='$tahun'  WHERE id_buku='$id'";
$data = mysqli_query($koneksi, $query); 
if($data) {
echo"<script>alert('data tersimpan'); window.location.assign('?halaman=buku'); </script>";
}else{
echo"<script>alert('data gagal tersimpan'); window.location.assign('?Phalaman=buku'); </script>";
}
}
?>