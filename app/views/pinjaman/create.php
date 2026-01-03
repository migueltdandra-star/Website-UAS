<h2>Ajukan Pinjaman</h2>

<form method="POST" action="index.php?c=pinjaman&m=store">

    Anggota:<br>
    <select name="anggota_id" required>
        <?php while($a = $listAnggota->fetch_assoc()): ?>
            <option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
        <?php endwhile; ?>
    </select><br><br>

    Jenis Pinjaman:<br>
    <select name="jenis">
        <option value="konsumtif">Konsumtif</option>
        <option value="produktif">Produktif</option>
        <option value="investasi">Investasi</option>
        <option value="mikro">Mikro</option>
    </select><br><br>

    Jumlah:<br>
    <input type="number" name="jumlah" required><br><br>

    Bunga (%):<br>
    <input type="number" step="0.01" name="bunga" required><br><br>

    Tenor (bulan):<br>
    <input type="number" name="tenor" required><br><br>

    Tanggal:<br>
    <input type="date" name="tanggal" required><br><br>

    <button type="submit">Simpan</button>
</form>
