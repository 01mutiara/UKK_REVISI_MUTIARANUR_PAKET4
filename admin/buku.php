<br> 
<h4>Data Buku</h4> 

<a href="dashboard.php" class="btn btn-secondary mb-2">← Kembali</a>
<a href="?halaman=tambah_buku" class="btn btn-primary mb-2">+ Tambah Data Buku</a>

<table class="table table-bordered mt-3">
<tr class="fw-bold">
<td>No</td>
<td>Judul</td>
<td>Pengarang</td>
<td>Penerbit</td>
<td>Tahun</td>
<td>Kelola</td>
</tr>

<?php
include '../koneksi.php';
$no = 1;
$query = "SELECT * FROM buku ORDER BY id_buku DESC";
$data = mysqli_query($koneksi, $query);

if ($data && mysqli_num_rows($data) > 0) {
    foreach($data as $buku){ ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $buku['judul'] ?></td>
        <td><?= $buku['pengarang'] ?></td>
        <td><?= $buku['penerbit'] ?></td>
        <td><?= $buku['tahun'] ?></td>
        <td>
            <a class="btn btn-warning" href="?halaman=edit_buku&id=<?= $buku['id_buku'] ?>">Edit</a>
            <a onclick="return confirm('Yakin dihapus')" class="btn btn-danger" href="?halaman=hapus_buku&id=<?= $buku['id_buku'] ?>">Hapus</a>
        </td>
    </tr>
<?php } 
} else {
    echo "<tr><td colspan='6' class='text-center'>Data buku tidak ada</td></tr>";
}
?>

</table>