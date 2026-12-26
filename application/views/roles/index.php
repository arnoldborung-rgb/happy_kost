<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Role</h5>
        <a href="<?= base_url('roles/tambah'); ?>" class="btn btn-primary btn-sm mb-0">+ Tambah Role</a>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center mb-0">
            <thead><tr><th>#</th><th>Nama Role</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $no = 1; foreach ($roles as $r): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><strong><?= $r['role_name']; ?></strong></td>
                    <td>
                        <a href="<?= base_url('roles/edit/' . $r['id']); ?>" class="btn btn-warning btn-sm mb-0">Edit</a>
                        <a href="<?= base_url('roles/hapus/' . $r['id']); ?>" class="btn btn-danger btn-sm mb-0" onclick="return confirm('Hapus role ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>