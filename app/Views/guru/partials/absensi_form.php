<?php if (!empty($absensi)): ?>
    <div class="table-responsive">
        <table class="table table-sm table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th width="10%">NIS</th>
                    <th width="25%">Nama Siswa</th>
                    <th width="15%">Masuk</th>
                    <th width="15%">Pulang</th>
                    <th width="15%">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($absensi as $a): ?>
                <tr>
                    <td><strong><?= esc($a['nis'] ?? '-') ?></strong></td>
                    <td><?= esc($a['nama_siswa'] ?? '-') ?></td>
                    <td><?= esc($a['waktu_masuk'] ?? '-') ?></td>
                    <td><?= esc($a['waktu_pulang'] ?? '-') ?></td>
                    <td>
                        <?php 
                            $status = $a['status'] ?? 'belum';
                            $badgeClass = [
                                'hadir' => 'success',
                                'sakit' => 'warning',
                                'izin' => 'info',
                                'alpa' => 'danger',
                                'belum' => 'secondary'
                            ][$status] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center py-3">
        <i class="fas fa-info-circle me-2"></i>
        Belum ada data absensi siswa untuk tanggal <?= date('d-m-Y', strtotime($tanggal)) ?>
    </div>
<?php endif; ?>
