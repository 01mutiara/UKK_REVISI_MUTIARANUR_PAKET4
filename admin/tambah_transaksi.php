<?php
include '../koneksi.php';
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
$buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE status='Ada'");
?>

<h4> Tambah Peminjaman</h4>
<form method="post" action="#" class="mt-3">

<select name="id_anggota" class="form-control mb-2" required>
<option value=""> === Pilih Anggota == </option>
<?php while($data = mysqli_fetch_assoc($anggota)){ ?>
<option value="<?= $data['id_anggota'] ?>"><?= $data['nama'] ?></option>
<?php } ?>
</select>

<select name="id_buku" class="form-control mb-2" required>
<option value="">=== Pilih Buku == </option>
<?php while($data = mysqli_fetch_assoc($buku)){ ?>
<option value="<?= $data['id_buku'] ?>"><?= $data['judul'] ?></option>
<?php } ?>
</select>

<input name="tanggal_pinjam" type="datetime-local" class="form-control mb-2" required>

<button name="tombol" type="submit" class="btn btn-primary">SIMPAN</button>
</form>

<?php
if(isset($_POST['tombol'])){

$id_anggota = $_POST['id_anggota'];
$id_buku = $_POST['id_buku'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$status = "dipinjam";

$query = "INSERT INTO transaksi 
(id_anggota, id_buku, tanggal_pinjam, status) 
VALUES 
('$id_anggota', '$id_buku', '$tanggal_pinjam', '$status')";

$data = mysqli_query($koneksi, $query);

if($data){
    mysqli_query($koneksi, "UPDATE buku SET status='tidak' WHERE id_buku='$id_buku'");
    echo "<script>alert('data peminjaman tersimpan');window.location='?halaman=transaksi';</script>";
}else{
    die("Query gagal: ".mysqli_error($koneksi));
}
}
?>