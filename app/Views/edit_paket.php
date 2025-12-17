<form action="index.php?action=update_paket" method="POST" enctype="multipart/form-data">
    <!-- Kode Paket di-readonly agar tidak diubah (karena jadi referensi nama file gambar) -->
    <div class="mb-3">
        <label for="kode_paket" class="form-label">Kode Paket</label>
        <input type="text" class="form-control" name="kode_paket" value="<?= $dataPaket['kode_paket']; ?>" readonly>
    </div>

    <div class="mb-3">
        <label for="nama_paket" class="form-label">Nama Paket</label>
        <input type="text" class="form-control" name="nama_paket" value="<?= $dataPaket['nama_paket']; ?>" required>
    </div>

    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" name="deskripsi" rows="4" required><?= $dataPaket['deskripsi']; ?></textarea>
    </div>

    <div class="mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" class="form-control" name="harga" value="<?= $dataPaket['harga']; ?>" required>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="index.php?action=paket_views" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Update Data</button>
    </div>
</form>