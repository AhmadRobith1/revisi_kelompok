<!-- PENTING: enctype="multipart/form-data" wajib ada untuk upload file -->
<form action="index.php?action=simpan_paket" method="POST" enctype="multipart/form-data">
    
    <div class="mb-3">
        <label for="kode_paket" class="form-label">Kode Paket (Angka)</label>
        <input type="text" class="form-control" id="kode_paket" name="kode_paket" required placeholder="Contoh: KD-101">
    </div>

    <div class="mb-3">
        <label for="nama_paket" class="form-label">Nama Paket</label>
        <input type="text" class="form-control" id="nama_paket" name="nama_paket" required placeholder="Contoh: Paket Wedding Gold">
    </div>
    
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required placeholder="Rincian paket..."></textarea>
    </div>

    <div class="mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" class="form-control" id="harga" name="harga" required placeholder="Contoh: 5000000">
    </div>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <button type="button" class="btn btn-secondary me-md-2" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>