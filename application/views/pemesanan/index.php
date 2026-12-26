<div class="container-fluid py-4">
    <?php if ($this->session->flashdata('sukses')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('sukses'); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header pb-0">
            <h6>Pemesanan Kamar dari Website</h6>
        </div>
        <div class="card-body px-0 pt-0 pb-2">
            <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kamar</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No. WhatsApp</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal Masuk</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Durasi</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pemesanan)): ?>
                            <tr><td colspan="7" class="text-center py-4">Belum ada pemesanan masuk.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($pemesanan as $p): ?>
                        <tr>
                            <td><p class="text-sm font-weight-bold mb-0 ps-3"><?= $p['nama']; ?></p></td>
                            <td><p class="text-sm mb-0"><?= strtoupper($p['kode_kamar']); ?></p></td>
                            <td><p class="text-sm mb-0"><?= $p['no_hp']; ?></p></td>
                            <td><p class="text-sm mb-0"><?= date('d-m-Y', strtotime($p['tanggal_masuk'])); ?></p></td>
                            <td><p class="text-sm mb-0"><?= $p['durasi']; ?> bulan</p></td>
                            <td>
                                <?php
                                    $warna = 'warning';
                                    if ($p['status'] == 'Disetujui') $warna = 'success';
                                    if ($p['status'] == 'Ditolak') $warna = 'danger';
                                ?>
                                <span class="badge badge-sm bg-gradient-<?= $warna; ?>"><?= $p['status']; ?></span>
                            </td>
                            <td>
                                <?php if ($p['status'] == 'Menunggu'): ?>
                                    <a href="<?= base_url('pemesanan/setujui/' . $p['id']); ?>" class="btn btn-sm bg-gradient-success mb-0" onclick="return confirm('Setujui pemesanan ini? Kamar akan jadi Terisi.')">Setujui</a>
                                    <a href="<?= base_url('pemesanan/tolak/' . $p['id']); ?>" class="btn btn-sm bg-gradient-danger mb-0" onclick="return confirm('Tolak pemesanan ini?')">Tolak</a>
                                <?php else: ?>
                                    <span class="text-sm text-secondary">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>