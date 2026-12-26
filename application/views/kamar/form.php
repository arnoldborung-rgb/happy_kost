<div class="card">
    <div class="card-header"><h5 class="mb-0"><?= $title; ?></h5></div>
    <div class="card-body">
        <?= validation_errors('<p class="text-danger">', '</p>'); ?>
        <form method="post">
            <label>Kode Kamar</label>
            <input type="text" name="kode_kamar" class="form-control mb-3" placeholder="K-06"
                   value="<?= $kamar['kode_kamar'] ?? set_value('kode_kamar'); ?>" required>

            <label>Harga per Bulan</label>
            <input type="number" name="harga_per_bulan" class="form-control mb-3" placeholder="700000"
                   value="<?= $kamar['harga_per_bulan'] ?? set_value('harga_per_bulan'); ?>" required>

            <label>Fasilitas</label>
            <input type="text" name="fasilitas" class="form-control mb-3" placeholder="Kasur, Lemari, AC"
                   value="<?= $kamar['fasilitas'] ?? set_value('fasilitas'); ?>">

            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control mb-3"><?= $kamar['deskripsi'] ?? set_value('deskripsi'); ?></textarea>

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="Kosong" <?= isset($kamar) && $kamar['status'] == 'Kosong' ? 'selected' : ''; ?>>Kosong</option>
                <option value="Terisi" <?= isset($kamar) && $kamar['status'] == 'Terisi' ? 'selected' : ''; ?>>Terisi</option>
            </select>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('kamar'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>