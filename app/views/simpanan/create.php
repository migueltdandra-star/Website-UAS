<h2>Tambah Simpanan</h2>

<form method="POST" action="index.php?c=simpanan&m=store">

    Anggota:<br>
    <select name="anggota_id" required>
        <?php while($a = $listAnggota->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    Jenis Simpanan:<br>
    <select name="jenis">
        <option value="pokok">Pokok</option>
        <option value="wajib">Wajib</option>
        <option value="sukarela">Sukarela</option>
    </select><br><br>

    Jumlah:<br>
    <input type="number" name="jumlah" required><br><br>

    Tanggal:<br>
    <input type="date" name="tanggal" required><br><br>

    <button type="submit">Simpan</button>
</form>
