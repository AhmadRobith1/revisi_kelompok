<form action="index.php?action=proses_edit_booking" method="POST">
    <!-- ID Booking (readonly) -->
    <div class="mb-3">
        <label class="form-label">ID Booking</label>
        <input type="text" class="form-control" name="id_booking" id="edit_id_booking" readonly>
    </div>

    <!-- Nama -->
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" class="form-control" name="nama" id="edit_nama" required>
    </div>

    <!-- No HP -->
    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" class="form-control" name="no_hp" id="edit_hp" required>
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="edit_email" required>
    </div>

    <!-- Alamat -->
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat" id="edit_alamat" rows="3" required></textarea>
    </div>

    <!-- Dropdown Paket -->
    <div class="mb-3">
        <label class="form-label">Pilih Paket</label>
        <select class="form-control" name="kode_paket" id="edit_kode_paket" required>
            <option value="">-- Pilih Paket --</option>
            <?php foreach ($list_paket as $p): ?>
                <option value="<?= $p['kode_paket']; ?>">
                    <?= $p['nama_paket']; ?> - Rp<?= number_format($p['harga']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Tanggal Booking + Tanggal Selesai -->
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Booking</label>
        <input type="date" class="form-control" name="tanggal_booking" id="edit_tanggal_booking" min="<?php echo date('Y-m-d'); ?>" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Selesai</label>
        <input type="date" class="form-control" name="tanggal_selesai" id="edit_tanggal_selesai" min="<?php echo date('Y-m-d'); ?>" required>
    </div>
</div>
<label>Status</label>
<select name="status" class="form-control" id="edit_status">
    <option value="pending">Pending</option>
    <option value="confirmed">Confirmed</option>
    <option value="done">Done</option>
    <option value="cancelled">Cancelled</option>
</select>
<br>



    <!-- Button -->
    <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
        <button type="submit" class="btn btn-primary">Update Booking</button>
    </div>

</form>
<script>
document.getElementById('edit_tanggal_booking').addEventListener('change', function () {
    let tanggalBooking = this.value;
    let inputSelesai = document.getElementById('edit_tanggal_selesai');

    // Set minimum tanggal selesai = tanggal booking
    inputSelesai.min = tanggalBooking;

    // Jika tanggal selesai sekarang < tanggal booking → reset
    if (inputSelesai.value < tanggalBooking) {
        inputSelesai.value = tanggalBooking;
    }
});
</script>
