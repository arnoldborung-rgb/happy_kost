<div class="card">
    <div class="card-header"><h5 class="mb-0"><?= $title; ?></h5></div>
    <div class="card-body">
        <?= validation_errors('<p class="text-danger">', '</p>'); ?>
        <form method="post">
            <label>Nama Role</label>
            <input type="text" name="role_name" class="form-control mb-3" placeholder="Contoh: Pemilik, Penjaga, Penghuni"
                   value="<?= $role['role_name'] ?? ''; ?>" required>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('roles'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>