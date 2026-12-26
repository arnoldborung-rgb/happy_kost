<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Happy Kost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div style="font-size:48px;">🏠</div>
                        <h4 class="fw-bold mb-0">Happy Kost</h4>
                        <p class="text-muted mb-0">Login Admin</p>
                    </div>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger py-2"><?= $this->session->flashdata('error'); ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('auth/login'); ?>">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@happykost.com" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn text-white fw-bold w-100" style="background:#2563eb;">Login</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="<?= base_url(); ?>" class="text-decoration-none small">&larr; Kembali ke halaman utama</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>