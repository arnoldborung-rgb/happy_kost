<div class="card">
    <div class="card-header"><h5 class="mb-0"><?= $title; ?></h5></div>
    <div class="card-body">
        <?= validation_errors('<p class="text-danger">', '</p>'); ?>
        <form method="post">
            <label>Penghuni</label>
            <select name="penghuni_id" class="form-control mb-3" required>
                <option value="">- Pilih Penghuni -</option>
                <?php foreach ($penghuni as $p): ?>
                    <option value="<?= $p['id']; ?>" <?= isset($pembayaran) && $pembayaran['penghuni_id'] == $p['id'] ? 'selected' : ''; ?>>
                        <?= $p['nama']; ?> (<?= $p['kode_kamar']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Periode</label>
            <input type="month" name="periode" class="form-control mb-3"
                   value="<?= $pembayaran['periode'] ?? date('Y-m'); ?>" required>

            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control mb-3" placeholder="800000"
                   value="<?= $pembayaran['jumlah'] ?? ''; ?>" required>

            <label>Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar" class="form-control mb-3" value="<?= $pembayaran['tanggal_bayar'] ?? ''; ?>">

            <label>Metode</label>
            <select name="metode" class="form-control mb-3">
                <?php foreach (['Tunai', 'Transfer', 'E-Wallet'] as $m): ?>
                    <option value="<?= $m; ?>" <?= isset($pembayaran) && $pembayaran['metode'] == $m ? 'selected' : ''; ?>><?= $m; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Status</label>
            <select name="status" class="form-control mb-3">
                <option value="Belum Bayar" <?= isset($pembayaran) && $pembayaran['status'] == 'Belum Bayar' ? 'selected' : ''; ?>>Belum Bayar</option>
                <option value="Lunas" <?= isset($pembayaran) && $pembayaran['status'] == 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
            </select>

            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control mb-3"><?= $pembayaran['keterangan'] ?? ''; ?></textarea>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('pembayaran'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>