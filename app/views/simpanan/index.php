<h2>Data Simpanan</h2>
<a href="index.php?c=simpanan&m=create">+ Tambah Simpanan</a>

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Nama Anggota</th>
    <th>Jenis</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php $no=1; while($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= ucfirst($row['jenis']) ?></td>
    <td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
    <td><?= $row['tanggal'] ?></td>
</tr>
<?php endwhile; ?>
</table>
