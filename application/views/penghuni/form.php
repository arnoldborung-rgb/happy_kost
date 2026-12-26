<div class="card">
    <div class="card-header"><h5 class="mb-0"><?= $title; ?></h5></div>
    <div class="card-body">
        <?= validation_errors('<p class="text-danger">', '</p>'); ?>
        <form method="post">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control mb-3" value="<?= $penghuni['nama'] ?? ''; ?>" required>

            <label>Kamar</label>
            <select name="kamar_id" class="form-control mb-3" required>
                <option value="">- Pilih Kamar -</option>
                <?php foreach ($kamar as $k): ?>
                    <option value="<?= $k['id']; ?>" <?= isset($penghuni) && $penghuni['kamar_id'] == $k['id'] ? 'selected' : ''; ?>>
                        <?= $k['kode_kamar']; ?> - Rp <?= number_format($k['harga_per_bulan'], 0, ',', '.'); ?> (<?= $k['status']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Email</label>
            <input type="email" name="email" class="form-control mb-3" value="<?= $penghuni['email'] ?? ''; ?>">

            <label>Telepon / WA</label>
            <input type="text" name="telepon" class="form-control mb-3" value="<?= $penghuni['telepon'] ?? ''; ?>" required>

            <label>Alamat</label>
            <textarea name="alamat" class="form-control mb-3"><?= $penghuni['alamat'] ?? ''; ?></textarea>

            <label>Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control mb-3"
                   value="<?= $penghuni['tanggal_masuk'] ?? date('Y-m-d'); ?>" required>

            <?php if (isset($penghuni)): ?>
            <label>Tanggal Keluar</label>
            <input type="date" name="tanggal_keluar" class="form-control mb-3" value="<?= $penghuni['tanggal_keluar'] ?? ''; ?>">

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="Aktif" <?= $penghuni['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                <option value="Tidak Aktif" <?= $penghuni['status'] == 'Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
            </select>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('penghuni'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>