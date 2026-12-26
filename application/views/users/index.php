<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data User</h5>
        <a href="<?= base_url('users/tambah'); ?>" class="btn btn-primary btn-sm mb-0">+ Tambah User</a>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center mb-0">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= $u['name']; ?></strong></td>
                    <td><?= $u['email']; ?></td>
                    <td><?= $u['role_name']; ?></td>
                    <td><span class="badge bg-gradient-<?= $u['is_active'] ? 'success' : 'secondary'; ?>"><?= $u['is_active'] ? 'Aktif' : 'Nonaktif'; ?></span></td>
                    <td>
                        <a href="<?= base_url('users/edit/' . $u['id']); ?>" class="btn btn-warning btn-sm mb-0">Edit</a>
                        <a href="<?= base_url('users/hapus/' . $u['id']); ?>" class="btn btn-danger btn-sm mb-0" onclick="return confirm('Hapus user ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>