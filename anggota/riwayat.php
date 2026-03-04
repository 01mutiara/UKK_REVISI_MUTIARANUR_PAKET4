<h4> Daftar Riwayat Peminjaman :</h4>
<table class="table table-bordered">
<tr class="fw-bold">
<td>No</td>
 <td>Judul Buku</td>
<td>Tanggal Pinjam</td>
<td>Tanggal Kembali</td>
</tr>
<?php
$no = 1;
$query = "SELECT transaksi.*, buku.judul 
FROM transaksi 
JOIN buku ON buku.id_buku = transaksi.id_buku
WHERE transaksi.id_anggota = '$_SESSION[id_anggota]' 
AND transaksi.status = 'dikembalikan'";
$data = mysqli_query($koneksi, $query);

if(!$data){
    die("Query Error: " . mysqli_error($koneksi));
}

while ($dipinjam = mysqli_fetch_assoc($data)) {
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $dipinjam['judul'] ?></td>
<td><?= $dipinjam['tanggal_pinjam'] ?></td>
<td><?= $dipinjam['tanggal_kembali'] ?></td>
</tr>
<?php } ?>
</table>