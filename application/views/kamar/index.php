<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Kamar</h5>
        <a href="<?= base_url('kamar/tambah'); ?>" class="btn btn-primary btn-sm mb-0">+ Tambah Kamar</a>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Harga / Bulan</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kamar as $k): ?>
                <tr>
                    <td><strong><?= $k['kode_kamar']; ?></strong></td>
                    <td>Rp <?= number_format($k['harga_per_bulan'], 0, ',', '.'); ?></td>
                    <td><?= $k['fasilitas']; ?></td>
                    <td>
                        <span class="badge bg-gradient-<?= $k['status'] == 'Kosong' ? 'success' : 'secondary'; ?>">
                            <?= $k['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= base_url('kamar/edit/' . $k['id']); ?>" class="btn btn-warning btn-sm mb-0">Edit</a>
                        <a href="<?= base_url('kamar/hapus/' . $k['id']); ?>" class="btn btn-danger btn-sm mb-0" onclick="return confirm('Hapus kamar ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>