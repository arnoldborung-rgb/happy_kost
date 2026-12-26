<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><h5 class="mb-0">Profil Saya</h5></div>
    <div class="card-body">
        <form method="post" action="<?= base_url('profile/edit'); ?>">
            <label>Nama</label>
            <input type="text" name="name" class="form-control mb-3" value="<?= $user['name']; ?>" required>

            <label>Email</label>
            <input type="email" class="form-control mb-3" value="<?= $user['email']; ?>" disabled>

            <label>Role</label>
            <input type="text" class="form-control mb-3" value="<?= $user['role_name']; ?>" disabled>

            <label>Password Baru (kosongkan kalau tidak diganti)</label>
            <input type="password" name="password" class="form-control mb-3">

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>