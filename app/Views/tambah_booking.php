<form action="index.php?action=simpan_booking" method="POST">
    
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" name="nama" required placeholder="Nama Pelanggan">
    </div>

    <div class="mb-3">
        <label for="no_hp" class="form-label">No HP / WA</label>
        <input type="number" class="form-control" name="no_hp" required placeholder="08xxx">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" placeholder="nama@email.com">
    </div>

    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat Lengkap</label>
        <textarea class="form-control" name="alamat" rows="2" required placeholder="Alamat acara..."></textarea>
    </div>

    <div class="mb-3">
        <label for="kode_paket" class="form-label">Pilih Paket</label>
        <select class="form-select" name="kode_paket" required>
            <option value="">-- Pilih Paket --</option>
            <?php 
            // $data_paket dikirim dari BookingController->tambah()
            if(isset($data_paket)) {
                foreach($data_paket as $paket) {
                    echo '<option value="'.$paket['kode_paket'].'">'.
                         $paket['nama_paket'] . ' - Rp ' . number_format($paket['harga'],0,',','.').
                         '</option>';
                }
            }
            ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tanggal_booking" class="form-label">Tanggal Mulai</label>
            <input type="date" class="form-control" name="tanggal_booking" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
            <input type="date" class="form-control" name="tanggal_selesai" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status Awal</label>
        <select class="form-select" name="status">
            <option value="pending" selected>Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="done">Done</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <button type="button" class="btn btn-secondary me-md-2" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Booking</button>
    </div>
</form>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const tglMulai = document.querySelector('input[name="tanggal_booking"]');
    const tglSelesai = document.querySelector('input[name="tanggal_selesai"]');

    // Set min awal
    tglSelesai.min = tglMulai.value;

    // Jika tanggal mulai berubah
    tglMulai.addEventListener("change", function () {
        tglSelesai.min = this.value;

        // Jika tanggal selesai < tanggal mulai → otomatis disamakan
        if (tglSelesai.value < this.value) {
            tglSelesai.value = this.value;
        }
    });
});
</script>
