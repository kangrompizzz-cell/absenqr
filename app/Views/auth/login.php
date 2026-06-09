<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Absensi QR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; }
        .card { border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #667eea; border: none; }
        .btn-primary:hover { background-color: #5a67d8; }
    </style>
</head>
<body>
<div class="container h-100 d-flex justify-content-center align-items-center">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white text-center py-3">
                <img src="<?= logo_sekolah_url() ?>" alt="<?= nama_sekolah() ?>" class="rounded mx-auto d-block mb-2" style="max-height:80px; width:auto; object-fit:contain;">
                <h4><?= nama_sekolah() ?></h4>
                <small class="text-muted d-block">Tahun Ajaran <?= tahun_ajaran() ?></small>
                <small>Login dengan akun Anda</small>
            </div>
            <div class="card-body">
                <?php if(session()->getFlashdata('msg')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('msg') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <form action="/auth/login" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="loginPassword" class="form-control" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Tampilkan password">
                                <svg id="passwordIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const input = document.getElementById('loginPassword');
        const icon = document.getElementById('passwordIcon');
        const showing = input.getAttribute('type') === 'text';
        input.setAttribute('type', showing ? 'password' : 'text');

        if (showing) {
            icon.innerHTML = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/><path d="M8 5.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z"/>';
            this.setAttribute('aria-label', 'Tampilkan password');
        } else {
            icon.innerHTML = '<path d="M13.359 11.238l1.35 1.35a.5.5 0 0 1-.708.708l-1.29-1.29A8.473 8.473 0 0 1 8 13.5C3 13.5 0 8 0 8a13.134 13.134 0 0 1 2.223-2.87L.146 2.977a.5.5 0 1 1 .708-.708l13 13a.5.5 0 0 1-.708.708l-1.787-1.787A8.476 8.476 0 0 1 8 12.5c-3.45 0-5.739-2.15-7.082-4.18a8.54 8.54 0 0 1 1.97-2.346L1.15 4.324a.5.5 0 1 1 .7-.714l1.208 1.208A8.48 8.48 0 0 1 8 2.5c5 0 8 5.5 8 5.5a13.133 13.133 0 0 1-2.541 3.238z"/><path d="M6.106 4.106A2.5 2.5 0 0 1 8 5.5a2.5 2.5 0 0 1 2.224 3.472l.707.707A3.5 3.5 0 0 0 8 4.5c-.53 0-1.035.135-1.494.363z"/>';
            this.setAttribute('aria-label', 'Sembunyikan password');
        }
    });
</script>
</body>
</html>