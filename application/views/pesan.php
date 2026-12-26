<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Kamar - Happy Kost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #dde1e6; }</style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Pesan Kamar <?= strtoupper($kamar['kode_kamar']); ?></h4>
                    <p class="text-muted">Rp <?= number_format($kamar['harga_per_bulan'], 0, ',', '.'); ?> / bulan &middot; <?= $kamar['fasilitas']; ?></p>
                    <form method="post" action="<?= base_url('home/simpan_pesan'); ?>">
                        <input type="hidden" name="kamar_id" value="<?= $kamar['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Tanggal Masuk</label>
                                <input type="date" name="tanggal_masuk" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Durasi (bulan)</label>
                                <input type="number" name="durasi" class="form-control" value="1" min="1" required>
                            </div>
                        </div>
                        <button type="submit" class="btn text-white fw-bold w-100" style="background:#2563eb;">Kirim Pemesanan</button>
                        <a href="<?= base_url(); ?>" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>