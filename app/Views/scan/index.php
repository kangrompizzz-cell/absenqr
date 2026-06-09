<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Scan QR Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        body { background: #f8f9fa; }
        .scanner-card { max-width: 550px; margin: 30px auto; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .card-header { background: #4361ee; color: white; text-align: center; padding: 15px; }
        #reader { width: 100%; background: #000; min-height: 400px; }
        .result-area { padding: 15px; text-align: center; }
        .debug-area { background: #f0f0f0; padding: 10px; font-size: 12px; word-break: break-all; border-top: 1px solid #ddd; }
        .footer { text-align: center; padding: 15px; color: #6c757d; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="scanner-card">
        <div class="card-header">
            <h4><i class="fas fa-qrcode"></i> Scan QR Code Absensi</h4>
            <p class="mb-0 small">Arahkan kamera ke QR Code siswa/guru</p>
        </div>
        <div id="reader"></div>
        <div class="result-area" id="result">
            <div class="alert alert-info">Menunggu scan...</div>
        </div>
        <div class="debug-area" id="debug" style="display:none;">
            <strong>URL Scan:</strong> <span id="scannedUrl"></span><br>
            <strong>Status:</strong> <span id="debugStatus"></span>
        </div>
        <div class="footer">
            &copy; Sistem Absensi QR Code
        </div>
    </div>
</div>
<script>
    let html5QrCode;
    let scanning = true;

    function onScanSuccess(decodedText, decodedResult) {
        if (!scanning) return;
        scanning = false;
        
        // Tampilkan URL
        $('#scannedUrl').text(decodedText);
        $('#debug').show();
        
        console.log('Scanned URL:', decodedText);
        $('#result').html('<div class="alert alert-warning">Memproses...</div>');
        $('#debugStatus').text('Mengirim request...');
        
        $.ajax({
            url: decodedText,
            type: 'POST',
            data: {},
            timeout: 10000,
            success: function(res) {
                $('#debugStatus').text('Success: ' + JSON.stringify(res));
                if (res.status === 'success') {
                    $('#result').html('<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' + res.message + '</div>');
                } else {
                    $('#result').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ' + res.message + '</div>');
                }
                setTimeout(() => { scanning = true; }, 3000);
            },
            error: function(xhr, status, error) {
                let errMsg = status + ' - ' + error;
                if (xhr.status) errMsg += ' (HTTP ' + xhr.status + ')';
                $('#debugStatus').text('Error: ' + errMsg);
                console.error('AJAX Error:', status, error, xhr);
                $('#result').html('<div class="alert alert-danger">Gagal: ' + errMsg + '<br>Periksa URL dan koneksi.</div>');
                setTimeout(() => { scanning = true; }, 5000);
            }
        });
    }

    $(document).ready(function() {
        html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 250, height: 250 } },
            onScanSuccess
        ).catch(err => {
            console.error(err);
            $('#result').html('<div class="alert alert-danger">Gagal mengakses kamera. Berikan izin kamera.</div>');
        });
    });
</script>
</body>
</html>