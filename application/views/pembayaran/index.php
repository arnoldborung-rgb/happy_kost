<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Pembayaran</h5>
        <a href="<?= base_url('pembayaran/tambah'); ?>" class="btn btn-primary btn-sm mb-0">+ Tambah Pembayaran</a>
    </div>
    <div class="table-responsive">
        <table class="table align-items-center mb-0">
            <thead>
                <tr><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Jumlah</th><th>Tanggal Bayar</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pembayaran as $p): ?>
                <tr>
                    <td><strong><?= $p['nama']; ?></strong></td>
                    <td><?= $p['kode_kamar']; ?></td>
                    <td><?= date('M Y', strtotime($p['periode'] . '-01')); ?></td>
                    <td>Rp <?= number_format($p['jumlah'], 0, ',', '.'); ?></td>
                    <td><?= $p['tanggal_bayar'] ? date('d-m-Y', strtotime($p['tanggal_bayar'])) : '-'; ?></td>
                    <td><?= $p['metode'] ?? '-'; ?></td>
                    <td><span class="badge bg-gradient-<?= $p['status'] == 'Lunas' ? 'success' : 'danger'; ?>"><?= $p['status']; ?></span></td>
                    <td>
                        <a href="<?= base_url('pembayaran/edit/' . $p['id']); ?>" class="btn btn-warning btn-sm mb-0">Edit</a>
                        <a href="<?= base_url('pembayaran/hapus/' . $p['id']); ?>" class="btn btn-danger btn-sm mb-0" onclick="return confirm('Hapus pembayaran ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>