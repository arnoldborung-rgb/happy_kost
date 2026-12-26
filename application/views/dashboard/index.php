<div class="row">
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card" style="background-color:#2563eb; color:#fff;">
            <div class="card-body">
                <p class="text-sm mb-0 text-white">Total Kamar</p>
                <h5 class="font-weight-bolder text-white"><?= $total_kamar; ?></h5>
                <span class="text-sm text-white"><?= $kamar_kosong; ?> kosong, <?= $kamar_terisi; ?> terisi</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card" style="background-color:#2563eb; color:#fff;">
            <div class="card-body">
                <p class="text-sm mb-0 text-white">Penghuni Aktif</p>
                <h5 class="font-weight-bolder text-white"><?= $total_penghuni; ?></h5>
                <span class="text-sm text-white">orang</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card" style="background-color:#2563eb; color:#fff;">
            <div class="card-body">
                <p class="text-sm mb-0 text-white">Pemasukan Bulan Ini</p>
                <h5 class="font-weight-bolder text-white">Rp <?= number_format($pemasukan, 0, ',', '.'); ?></h5>
                <span class="text-sm text-white"><?= date('F Y'); ?></span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 mb-4">
        <div class="card" style="background-color:#2563eb; color:#fff;">
            <div class="card-body">
                <p class="text-sm mb-0 text-white">Belum Bayar</p>
                <h5 class="font-weight-bolder text-white"><?= $belum_bayar; ?></h5>
                <span class="text-sm text-white">tagihan</span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Selamat datang di Happy Kost</h5>
        <p class="mb-0">Kelola kamar, penghuni, dan pembayaran lewat menu di sebelah kiri.</p>
    </div>
</div>