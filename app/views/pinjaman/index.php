<h2>Data Pinjaman</h2>
<a href="index.php?c=pinjaman&m=create">+ Ajukan Pinjaman</a>

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Jenis</th>
    <th>Jumlah</th>
    <th>Bunga (%)</th>
    <th>Tenor (bulan)</th>
    <th>Status</th>
</tr>

<?php $no=1; while($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= ucfirst($row['jenis']) ?></td>
    <td>Rp <?= number_format($row['jumlah'],0,',','.') ?></td>
    <td><?= $row['bunga'] ?></td>
    <td><?= $row['tenor'] ?></td>
    <td><?= ucfirst($row['status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
