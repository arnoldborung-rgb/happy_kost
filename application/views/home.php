<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Happy Kost - Kost Nyaman di Singaraja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #dde1e6; }
        .hero {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            padding: 70px 0 90px;
        }
        .card-kamar {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            transition: transform .2s;
        }
        .card-kamar:hover { transform: translateY(-5px); }
        .card-kamar .kepala {
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            color: white;
            padding: 26px;
            text-align: center;
            font-size: 44px;
        }
        .harga { color: #2563eb; }
        .fasilitas { list-style: none; padding: 0; margin: 0; }
        .fasilitas li::before { content: "✓ "; color: #16a34a; font-weight: bold; }
        .angka { font-size: 30px; font-weight: bold; color: #2563eb; }
    </style>
</head>
<body>

<?php if ($this->session->flashdata('sukses')): ?>
    <div class="alert alert-success text-center mb-0 rounded-0"><?= $this->session->flashdata('sukses'); ?></div>
<?php endif; ?>

<nav class="navbar bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" style="color:#2563eb;" href="<?= base_url(); ?>">🏠 Happy Kost</a>
        <a href="<?= base_url('auth'); ?>" class="btn text-white fw-bold" style="background:#2563eb;">Login Admin</a>
    </div>
</nav>

<div class="hero text-white text-center">
    <div class="container">
        <h1 class="fw-bold display-5">Selamat Datang di Happy Kost</h1>
        <p class="lead">Kost nyaman, bersih, dan terjangkau di Singaraja, Bali.</p>
        <a href="#kamar" class="btn btn-light fw-bold px-4 mt-2">Lihat Kamar Tersedia</a>
    </div>
</div>

<div class="container" style="margin-top:-45px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body row text-center py-3">
            <div class="col-4">
                <div class="angka"><?= count($kamar); ?></div>
                <small class="text-muted">Total Kamar</small>
            </div>
            <div class="col-4">
                <div class="angka"><?= count(array_filter($kamar, function($k){ return $k['status'] == 'Kosong'; })); ?></div>
                <small class="text-muted">Kamar Kosong</small>
            </div>
            <div class="col-4">
                <div class="angka">Rp <?= number_format(min(array_column($kamar, 'harga_per_bulan'))/1000, 0); ?>rb</div>
                <small class="text-muted">Mulai Dari / Bulan</small>
            </div>
        </div>
    </div>
</div>

<div class="container py-5" id="kamar">
    <h3 class="fw-bold mb-4">Daftar Kamar</h3>
    <div class="row">
        <?php foreach ($kamar as $k): ?>
        <div class="col-md-4 mb-4">
            <div class="card card-kamar h-100">
                <div class="kepala">🛏️</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0"><?= strtoupper($k['kode_kamar']); ?></h5>
                        <span class="badge bg-<?= $k['status'] == 'Kosong' ? 'success' : 'secondary'; ?>"><?= $k['status']; ?></span>
                    </div>
                    <h4 class="harga fw-bold mt-3">Rp <?= number_format($k['harga_per_bulan'], 0, ',', '.'); ?><small class="text-muted fs-6"> / bulan</small></h4>
                    <ul class="fasilitas mt-2">
                        <?php foreach (explode(',', $k['fasilitas']) as $f): ?>
                            <li><?= trim($f); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="text-muted mt-2 mb-0"><?= $k['deskripsi']; ?></p>
                    <?php if ($k['status'] == 'Kosong'): ?>
                        <a href="<?= base_url('home/pesan/' . $k['id']); ?>" class="btn text-white fw-bold w-100 mt-3" style="background:#2563eb;">Pesan Kamar Ini</a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 mt-3" disabled>Kamar Terisi</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<footer class="text-center text-muted py-3">
    <small>&copy; <?= date('Y'); ?> Happy Kost, Singaraja, Bali</small>
</footer>

</body>
</html>