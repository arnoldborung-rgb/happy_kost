<div class="card">
    <div class="card-header"><h5 class="mb-0"><?= $title; ?></h5></div>
    <div class="card-body">
        <?= validation_errors('<p class="text-danger">', '</p>'); ?>
        <form method="post">
            <label>Nama</label>
            <input type="text" name="name" class="form-control mb-3" value="<?= $user['name'] ?? ''; ?>" required>

            <label>Email</label>
            <input type="email" name="email" class="form-control mb-3" value="<?= $user['email'] ?? ''; ?>" required>

            <label>Password <?= isset($user) ? '(kosongkan kalau tidak diganti)' : ''; ?></label>
            <input type="password" name="password" class="form-control mb-3" <?= isset($user) ? '' : 'required'; ?>>

            <label>Role</label>
            <select name="role_id" class="form-control mb-3">
                <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id']; ?>" <?= isset($user) && $user['role_id'] == $r['id'] ? 'selected' : ''; ?>><?= $r['role_name']; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Status</label>
            <select name="is_active" class="form-control mb-3">
                <option value="1" <?= !isset($user) || $user['is_active'] ? 'selected' : ''; ?>>Aktif</option>
                <option value="0" <?= isset($user) && !$user['is_active'] ? 'selected' : ''; ?>>Nonaktif</option>
            </select>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('users'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>