<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Code Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="X-CSRF-TOKEN" content="<?= csrf_hash() ?>">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        #reader { border: none !important; background: #f8f9fa; }
        #reader__scan_region video { border-radius: 8px !important; box-shadow: 0 4px 12px rgba(0,0,0,0.08); object-fit: cover !important; }
        #reader button { background-color: #0d6efd !important; color: white !important; border: none !important; padding: 8px 18px !important; font-size: 14px !important; border-radius: 6px !important; font-weight: 600 !important; cursor: pointer !important; transition: all 0.2s ease; box-shadow: 0 2px 4px rgba(13, 110, 253, 0.2); margin-top: 12px; }
        #reader button:hover { background-color: #0b5ed7 !important; box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3); }
        #reader select { padding: 8px 12px !important; border-radius: 6px !important; border: 1px solid #ced4da !important; background-color: #fff !important; font-size: 14px !important; color: #495057 !important; outline: none !important; margin-bottom: 12px; max-width: 100%; }
        #reader a { display: none !important; }
        .back-btn { position: absolute; top: 20px; left: 20px; text-decoration: none; font-weight: 600; }
        
        /* Style Tambahan untuk Tombol Pilihan Absen */
        .btn-check:checked + .btn-outline-primary {
            background-color: #0d6efd;
            color: #fff;
        }
        .btn-check:checked + .btn-outline-success {
            background-color: #198754;
            color: #fff;
        }
    </style>
</head>
<body>

<a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-secondary back-btn">
    <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
</a>

<div class="container py-5">
    <div class="row mb-4 text-center" style="margin-top: 20px;">
        <div class="col-12">
            <h1 class="text-dark" style="font-weight: 700;">Scan QR Code Absensi</h1>
            <p class="text-muted">Pilih mode absensi terlebih dahulu, lalu arahkan kode QR ke kamera.</p>
        </div>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-md-6 col-lg-5 text-center">
            <div class="bg-white p-3 shadow-sm rounded-3 border d-inline-flex justify-content-center gap-2">
                <input type="radio" class="btn-check" name="tipe_absen" id="mode_masuk" value="masuk" checked autocomplete="off">
                <label class="btn btn-outline-primary px-4 py-2" for="mode_masuk" style="font-weight: 600; border-radius: 8px;">
                    <i class="fas fa-sign-in-alt me-2"></i> Absen Masuk
                </label>

                <input type="radio" class="btn-check" name="tipe_absen" id="mode_pulang" value="pulang" autocomplete="off">
                <label class="btn btn-outline-success px-4 py-2" for="mode_pulang" style="font-weight: 600; border-radius: 8px;">
                    <i class="fas fa-sign-out-alt me-2"></i> Absen Pulang
                </label>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5 mb-4">
            <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header text-white py-3 text-center" style="background: linear-gradient(45deg, #0d6efd, #0a58ca) !important;">
                    <h5 class="card-title mb-0" style="font-weight: 600; font-size: 1.1rem;">
                        <i class="fas fa-camera me-2"></i> Kamera Utama
                    </h5>
                </div>
                <div class="card-body bg-light p-4 text-center">
                    <div id="reader"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-5 mb-4">
            <div class="card shadow border-0" style="border-radius: 12px; height: 100%;">
                <div class="card-header bg-dark text-white py-3 text-center">
                    <h5 class="card-title mb-0" style="font-weight: 600; font-size: 1.1rem;">
                        <i class="fas fa-info-circle me-2"></i> Status Respon
                    </h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center p-4">
                    <div id="result-box" class="w-100 text-center py-5 px-3 mb-0" style="border: 2px dashed #dee2e6; border-radius: 10px; min-height: 220px; display: flex; align-items: center; justify-content: center; flex-direction: column;">
                        <div id="status-icon" class="mb-3">
                            <i class="fas fa-qrcode fa-4x text-muted" style="opacity: 0.3;"></i>
                        </div>
                        <div id="result" style="font-size: 1.1rem; font-weight: 600; color: #6c757d;">
                            Menunggu QR Code dipindai...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const resultBox = document.getElementById('result-box');
    const resultText = document.getElementById('result');
    const statusIcon = document.getElementById('status-icon');

    let isProcessing = false;

    // 1. Inisialisasi scanner dengan mematikan rememberLastUsedCamera agar browser tidak menggantung mencari ID device lama
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { 
            fps: 10, 
            qrbox: { width: 250, height: 250 }, 
            rememberLastUsedCamera: false 
        }, false
    );

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return;
        isProcessing = true;

        // 2. PERBAIKAN UTAMA: Gunakan pause() pada object inner html5QrCode, JANGAN gunakan clear()
        if (html5QrcodeScanner.html5QrCode && html5QrcodeScanner.html5QrCode.isScanning) {
            html5QrcodeScanner.html5QrCode.pause();
        }

        resultBox.style.borderColor = '#0d6efd';
        resultBox.style.backgroundColor = 'transparent';
        statusIcon.innerHTML = '<div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>';
        resultText.innerHTML = '<span class="text-primary">Memproses data absensi...</span>';

        const tipeAbsenAktif = document.querySelector('input[name="tipe_absen"]:checked').value;

        fetch('<?= site_url('scan/proses_absensi') ?>', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="X-CSRF-TOKEN"]').content
            },
            body: JSON.stringify({
                qr_data: decodedText,
                tipe_absen: tipeAbsenAktif
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.token) {
                document.querySelector('meta[name="X-CSRF-TOKEN"]').content = data.token;
            }
            if (data.status === 'success') {
                resultBox.style.borderColor = '#198754';
                resultBox.style.backgroundColor = '#f1fbf7';
                statusIcon.innerHTML = '<i class="fas fa-check-circle fa-4x text-success"></i>';
                resultText.innerHTML = `<span class="text-success">${data.message}</span>`;
            } else {
                resultBox.style.borderColor = '#dc3545';
                resultBox.style.backgroundColor = '#fdf2f3';
                statusIcon.innerHTML = '<i class="fas fa-times-circle fa-4x text-danger"></i>';
                resultText.innerHTML = `<span class="text-danger">Gagal: ${data.message}</span>`;
            }

            // 3. Jeda waktu 2.5 detik lalu bangunkan kembali kamera secara mulus
            setTimeout(() => {
                resetStatusBox();
                isProcessing = false;
                
                // PERBAIKAN: Gunakan resume() untuk mengaktifkan kembali pembacaan sensor kamera
                if (html5QrcodeScanner.html5QrCode) {
                    html5QrcodeScanner.html5QrCode.resume();
                }
            }, 2500);
        })
        .catch(error => {
            console.error('Error:', error);
            resultBox.style.borderColor = '#dc3545';
            resultBox.style.backgroundColor = '#fdf2f3';
            statusIcon.innerHTML = '<i class="fas fa-exclamation-triangle fa-4x text-danger"></i>';
            resultText.innerHTML = '<span class="text-danger">Terjadi kesalahan koneksi server.</span>';

            setTimeout(() => {
                resetStatusBox();
                isProcessing = false;
                if (html5QrcodeScanner.html5QrCode) {
                    html5QrcodeScanner.html5QrCode.resume();
                }
            }, 2500);
        });
    }

    function onScanFailure(error) {}

    function resetStatusBox() {
        resultBox.style.borderColor = '#dee2e6';
        resultBox.style.backgroundColor = 'transparent';
        statusIcon.innerHTML = '<i class="fas fa-qrcode fa-4x text-muted" style="opacity: 0.3;"></i>';
        resultText.innerHTML = 'Menunggu QR Code dipindai...';
    }

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>
</body>
</html>