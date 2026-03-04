<br>
<h4>Data Peminjaman</h4>

<a href="dashboard.php" class="btn btn-secondary mb-2">← Kembali</a>
<a href="?halaman=tambah_transaksi" class="btn btn-primary mb-2">
 + Tambah Data Peminjaman
</a>

<table class="table table-bordered mt-3">
<tr class="fw-bold">
<td>No</td>
<td>Nama Anggota</td>
<td>Buku</td>
<td>Tanggal Pinjam</td>
<td>Kelola</td>
</tr>

<?php
include '../koneksi.php';
$no = 1;

$query = "SELECT * FROM transaksi,buku,anggota
WHERE buku.id_buku=transaksi.id_buku
AND anggota.id_anggota=transaksi.id_anggota
AND transaksi.status='dipinjam'
ORDER BY transaksi.id_transaksi DESC";

$data = mysqli_query($koneksi, $query);

if ($data && mysqli_num_rows($data) > 0) {
    while ($dipinjam = mysqli_fetch_assoc($data)) {

        $pesan = "Pengembalian buku oleh $dipinjam[nama], Buku $dipinjam[judul]";
        $isi = "'$pesan', $dipinjam[id_transaksi], $dipinjam[id_buku]";
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $dipinjam['nama'] ?></td>
<td><?= $dipinjam['judul'] ?></td>
<td><?= $dipinjam['tanggal_pinjam'] ?></td>
<td>

<a onclick="dikembalikan(<?= $isi ?>)" class="btn btn-success">Pengembalian</a>

<?php
$pesan = "Kamu yakin ingin menghapus data $dipinjam[nama], $dipinjam[judul]";
$isi = "'$pesan', $dipinjam[id_transaksi], $dipinjam[id_buku]";
?>
<a onclick="hapus(<?= $isi ?>)" class="btn btn-danger">Hapus</a>

</td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>Tidak ada data peminjaman</td></tr>";
}
?>
</table>

<hr>

<h4>Data Pengembalian</h4>
<table class="table table-bordered mt-3">
<tr class="fw-bold">
<td>No</td>
<td>Nama</td>
<td>Buku</td>
<td>Tanggal Pinjam</td>
<td>Tanggal Pengembalian</td>
<td>Kelola</td>
</tr>

<?php
$no = 1;

$query = "SELECT * FROM transaksi,buku,anggota
WHERE buku.id_buku=transaksi.id_buku
AND anggota.id_anggota=transaksi.id_anggota
AND transaksi.status='dikembalikan'
ORDER BY transaksi.id_transaksi DESC";

$data = mysqli_query($koneksi, $query);

if ($data && mysqli_num_rows($data) > 0) {
    while ($dipinjam = mysqli_fetch_assoc($data)) {

        $pesan = "Kamu yakin ingin menghapus data $dipinjam[nama], $dipinjam[judul]";
        $isi = "'$pesan', $dipinjam[id_transaksi], $dipinjam[id_buku]";
?>
<tr>
<td><?= $no++; ?></td>
<td><?= $dipinjam['nama'] ?></td>
<td><?= $dipinjam['judul'] ?></td>
<td><?= $dipinjam['tanggal_pinjam'] ?></td>
<td><?= $dipinjam['tanggal_kembali'] ?></td>
<td>

<a onclick="hapus(<?= $isi ?>)" class="btn btn-danger">Hapus</a>

</td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='6' class='text-center'>Tidak ada data pengembalian</td></tr>";
}
?>
</table>

<script>
function dikembalikan(pesan,id_transaksi,id_buku){
    if(confirm(pesan)){
        window.location.href='?halaman=proses_dikembalikan&id='+id_transaksi+'&buku='+id_buku;
    }
}
function hapus(pesan,id_transaksi,id_buku){
    if(confirm(pesan)){
        window.location.href='?halaman=hapus_transaksi&id='+id_transaksi+'&buku='+id_buku;
    }
}
</script>