<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi - <?= esc($title ?? 'Guru') ?></title>
    <style>
        /* 1. Mengatur area batas luar cetak kertas A4 */
        @page { size: A4 landscape; margin: 20px 25px; }
        html, body { margin:0; padding:0; }
        
        /* 2. Berikan padding pada body agar konten memiliki jarak aman dari tepi kertas */
        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; 
            font-size:10px; 
            color:#000;
            padding: 10px 20px;
        }
        
        .header{display:flex; align-items:center; margin-bottom:15px}
        .logo{width:80px}
        .title{flex:1; text-align:center}
        .title h1{margin:0; font-size:14px}
        .title h2{margin:2px 0; font-size:12px}
        .title div{font-size:11px}
        
        /* 3. Mengubah table-layout ke auto agar kolom nama dapat melar secara fleksibel */
        table{width:100%; margin:0 auto; border-collapse:collapse; table-layout:auto; font-size:8.5px;}
        table th, table td{border:1px solid #000; padding:4px 3px; text-align:center; vertical-align:middle;}
        .small{font-size:7px;}
        
        /* CSS KOLOM NO & NAMA GURU */
        .no-col { width: 3%; text-align: center; }
        .name-col { width: 22%; text-align: left; padding-left: 6px; }
        .name-cell { 
            font-size: 9.5px;
            white-space: normal;       /* Mengizinkan teks turun per kata, bukan per huruf */
            word-break: keep-all;      /* Mencegah pemotongan kata di tengah huruf */
            overflow-wrap: break-word; /* Memotong baris hanya jika ruang benar-benar habis */
            line-height: 12px;
        }
        
        /* Kolom Tanggal & Total */
        .day-col{width: 2.2%; padding:2px 0px;}
        .tot-col{width: 2.5%; padding:2px 2px}
        
        .status{display:inline-block; min-width:16px; padding:1px 2px; border-radius:4px; font-weight:bold; font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;}
        .status-green{background:#c6efce; color:#000}
        .status-yellow{background:#fff2cc; color:#000}
        .status-blue{background:#cfe2f3; color:#000}
        .status-red{background:#f8cbad; color:#000}
    </style>
</head>
<body>

<div style="padding: 0 10px;">

    <div class="header">
        <div class="logo">
            <?php $logoData = logo_sekolah_data_uri(); ?>
            <?php if (!empty($logoData)): ?>
                <img src="<?= $logoData ?>" style="max-width:80px; max-height:60px;" />
            <?php else: ?>
                <div style="width:80px;height:60px;border:1px solid #000;display:flex;align-items:center;justify-content:center;font-weight:bold">LOGO</div>
            <?php endif; ?>
        </div>
        <div class="title">
            <h1><?= $heading ?? 'DAFTAR HADIR GURU' ?></h1>
            <h2><?= nama_sekolah() ?></h2>
            <div><?= tahun_ajaran() ?><?= !empty($periode_label) ? ' / ' . $periode_label : '' ?></div>
        </div>
        <div style="width:80px"></div>
    </div>

    <?php
    $month = (int)($bulan_num ?? date('n'));
    $year  = (int)($tahun ?? date('Y'));
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $days = [];
    for($d=1;$d<=$daysInMonth;$d++){
        $date = DateTime::createFromFormat('Y-n-j', "$year-$month-$d");
        $days[] = ['day'=>$d, 'wday'=>$date->format('D')];
    }
    // Remove Fridays ("Fri") from visible columns
    $visibleDays = array_values(array_filter($days, function($it){ return $it['wday'] !== 'Fri'; }));

    function renderStatusIcon($status) {
        $text = strtoupper(trim($status));
        if ($text === 'H' || stripos($text, 'HADIR') !== false) {
            return ['symbol' => 'H', 'class' => 'status-green'];
        }
        if ($text === 'I' || stripos($text, 'IZIN') !== false) {
            return ['symbol' => 'I', 'class' => 'status-yellow'];
        }
        if ($text === 'S' || stripos($text, 'SAKIT') !== false) {
            return ['symbol' => 'S', 'class' => 'status-blue'];
        }
        if ($text === 'A' || stripos($text, 'ALFA') !== false || stripos($text, 'ALPHA') !== false) {
            return ['symbol' => 'A', 'class' => 'status-red'];
        }
        return ['symbol' => '', 'class' => ''];
    }

    $people = [];
    if(!empty($guru) && is_array($guru)){
        foreach($guru as $g){ $people[] = ['id'=>($g['id']??null), 'nama'=>($g['nama_guru'] ?? $g['name'] ?? $g['nama'] ?? ''), 'gender'=>($g['jenis_kelamin']??$g['gender']??null)]; }
    } else {
        $names = [];
        foreach($absensi as $a){
            $name = $a['nama_guru'] ?? $a['name'] ?? $a['nama'] ?? null;
            $id = $a['nuptk'] ?? $a['id'] ?? null;
            if($name && !in_array($name, $names)){
                $names[] = $name;
                $people[] = ['id'=>$id, 'nama'=>$name, 'gender'=>($a['jenis_kelamin']??null)];
            }
        }
    }

    $matrix = [];
    foreach($people as $p){ $matrix[$p['nama']] = array_fill(1, $daysInMonth, ''); }
    foreach($absensi as $a){
        $name = $a['nama_guru'] ?? $a['name'] ?? $a['nama'] ?? null;
        $dateStr = $a['tanggal'] ?? $a['date'] ?? null;
        if(!$name || !$dateStr) continue;
        $dt = new DateTime($dateStr);
        $day = (int)$dt->format('j');
        $status = strtoupper($a['status'] ?? $a['keterangan'] ?? '');
        if(isset($matrix[$name][$day])) $matrix[$name][$day] = $status;
    }
    ?>

    <div style="margin-bottom:8px"><strong>Bulan :</strong> <?= $bulan_label ?? ($month . ' / ' . $year) ?></div>

    <table>
        <thead>
            <tr>
                <th class="no-col">No</th>
                <th class="name-col">Nama Guru</th>
                <?php foreach($visibleDays as $d): ?>
                    <th class="small day-col"><?= $d['wday'] ?></th>
                <?php endforeach; ?>
                <th>H</th><th>I</th><th>S</th><th>A</th><th>Total</th>
            </tr>
            <tr>
                <th></th>
                <th></th>
                <?php foreach($visibleDays as $d): ?>
                    <th class="small day-col"><?= sprintf('%02d', $d['day']) ?></th>
                <?php endforeach; ?>
                <th></th><th></th><th></th><th></th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; foreach($people as $p):
            $row = $matrix[$p['nama']];
            $cH = $cI = $cS = $cA = 0;
        ?>
            <tr>
                <td class="no-col"><?= $i ?></td>
                <td class="name-col">
                    <div class="name-cell"><?= $p['nama'] ?></div>
                </td>
                <?php foreach($visibleDays as $vd):
                    $d = $vd['day'];
                    $st = $row[$d] ?? '';
                    $stNorm = strtoupper(trim($st));
                    if($stNorm === 'H' || stripos($st,'hadir')!==false) $cH++;
                    elseif($stNorm === 'I' || stripos($st,'izin')!==false) $cI++;
                    elseif($stNorm === 'S' || stripos($st,'sakit')!==false) $cS++;
                    elseif($stNorm === 'A' || stripos($st,'alfa')!==false || stripos($st,'alpha')!==false) $cA++;
                    $icon = renderStatusIcon($st);
                ?>
                <td class="day-col"><span class="status <?= $icon['class'] ?>"><?= $icon['symbol'] ?></span></td>
                <?php endforeach; ?>
                <td class="tot-col"><?= $cH ?></td>
                <td class="tot-col"><?= $cI ?></td>
                <td class="tot-col"><?= $cS ?></td>
                <td class="tot-col"><?= $cA ?></td>
                <td class="tot-col"><?= ($cH+$cI+$cS+$cA) ?></td>
            </tr>
        <?php $i++; endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top:12px">
        <div>Jumlah guru: <?= count($people) ?></div>
        <?php if(array_filter(array_column($people,'gender'))):
            $male = $female = 0;
            foreach($people as $p){ if(strtolower($p['gender'])==='l' || strtolower($p['gender'])==='male' || strtolower($p['gender'])==='m') $male++; elseif(strtolower($p['gender'])==='p' || strtolower($p['gender'])==='female' || strtolower($p['gender'])==='f') $female++; }
        ?>
        <div>Laki-laki : <?= $male ?></div>
        <div>Perempuan : <?= $female ?></div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>