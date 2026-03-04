<h4> Tambah Data Buku</h4>
<form method="post" action="#" class="mt-3">
<input name="judul" type="text" class="form-control mb-2" placeholder="Judul" required>
<input name="pengarang" type="text" class="form-control mb-2" placeholder="Pengarang" required>
<input name="penerbit" type="text" class="form-control mb-2" placeholder="Penerbit" required>
<input name="tahun" type="number" class="form-control mb-2" placeholder="Tahun" required>
<button name="tombol" type="submit" class="btn btn-primary"> SIMPAN</button>
</form>

<?php
if(isset($_POST['tombol'])){

$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];


include '../koneksi.php';

$query = "INSERT INTO buku
(judul, pengarang, penerbit, tahun)
VALUES
('$judul','$pengarang','$penerbit','$tahun')";

$data = mysqli_query($koneksi, $query);

if($data){
echo "<script>alert('data tersimpan');location='?halaman=buku';</script>";
}else{
echo mysqli_error($koneksi);
}
}
?>