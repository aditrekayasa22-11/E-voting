<?php
$pageTitle = 'Hasil Quick Count';
require_once 'header.php';

// Get election status
$stmt = $pdo->query("SELECT status_pemilihan FROM settings WHERE id = 1");
$setting = $stmt->fetch();
$statusPemilihan = $setting['status_pemilihan'];

// Get results
$stmt = $pdo->query("
    SELECT c.*, COUNT(v.id) as jumlah_suara
    FROM candidates c
    LEFT JOIN votes v ON c.id = v.candidate_id
    GROUP BY c.id
    ORDER BY c.nomor_urut ASC
");
$candidates = $stmt->fetchAll();

// Calculate total votes
$totalSuara = array_sum(array_column($candidates, 'jumlah_suara'));

// Calculate percentages and find winner
$winner = null;
$maxVotes = 0;
foreach ($candidates as &$c) {
    $c['persentase'] = $totalSuara > 0 ? round(($c['jumlah_suara'] / $totalSuara) * 100, 1) : 0;
    if ($c['jumlah_suara'] > $maxVotes) {
        $maxVotes = $c['jumlah_suara'];
        $winner = $c;
    }
}
unset($c);

// Prepare chart data
$chartLabels = array_map(fn($c) => $c['nomor_urut'] . '. ' . $c['nama'], $candidates);
$chartData = array_map(fn($c) => (int)$c['jumlah_suara'], $candidates);
$chartColors = [
    'rgba(44, 123, 229, 0.8)',
    'rgba(0, 183, 74, 0.8)',
    'rgba(255, 169, 0, 0.8)',
    'rgba(230, 55, 87, 0.8)',
    'rgba(23, 193, 232, 0.8)',
    'rgba(111, 66, 193, 0.8)',
];
?>

<div class="row mb-4">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Hasil Quick Count</h2>
            <p class="text-muted">Hasil perhitungan suara pemilihan ketua organisasi</p>
        </div>
        <div>
            <span class="badge badge-<?= $statusPemilihan === 'dibuka' ? 'warning' : 'success' ?> fs-6 px-3 py-2">
                <i class="bi bi-<?= $statusPemilihan === 'dibuka' ? 'unlock' : 'lock' ?> me-1"></i>
                <?= $statusPemilihan === 'dibuka' ? 'PEMILIHAN DIBUKA' : 'PEMILIHAN DITUTUP' ?>
            </span>
        </div>
    </div>
</div>

<?php if ($statusPemilihan === 'dibuka'): ?>
<div class="alert alert-warning mb-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Pemilihan masih dibuka!</strong> Hasil quick count hanya dapat dilihat setelah pemilihan ditutup di menu <a href="pengaturan.php" class="alert-link">Pengaturan</a>.
</div>
<?php endif; ?>

<?php if ($statusPemilihan === 'ditutup'): ?>
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-trophy me-2"></i>Pemenang
            </div>
            <div class="card-body text-center">
                <?php if ($winner && $winner['jumlah_suara'] > 0): ?>
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <?php if ($winner['foto']): ?>
                                <img src="../uploads/kandidat/<?= $winner['foto'] ?>" alt="<?= htmlspecialchars($winner['nama']) ?>" class="img-fluid rounded" style="max-width: 150px;">
                            <?php else: ?>
                                <div class="candidate-img-placeholder d-inline-block" style="width: 150px; height: 150px; border-radius: 50%; font-size: 4rem;">
                                    <i class="bi bi-person"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-9 text-md-start">
                            <h2 class="text-success mb-1"><?= htmlspecialchars($winner['nama']) ?></h2>
                            <p class="text-muted mb-2"><?= htmlspecialchars($winner['kelas']) ?> | No. Urut: <?= $winner['nomor_urut'] ?></p>
                            <div class="d-flex gap-3 flex-wrap">
                                <div class="bg-light p-3 rounded">
                                    <div class="fs-3 fw-bold text-success"><?= $winner['jumlah_suara'] ?></div>
                                    <div class="text-muted small">Suara</div>
                                </div>
                                <div class="bg-light p-3 rounded">
                                    <div class="fs-3 fw-bold text-primary"><?= $winner['persentase'] ?>%</div>
                                    <div class="text-muted small">Persentase</div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-muted py-4">
                        <i class="bi bi-emoji-neutral fs-1"></i>
                        <p class="mt-2">Belum ada suara yang masuk</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2"></i>Grafik Hasil Suara
            </div>
            <div class="card-body">
                <canvas id="chartBar" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2"></i>Distribusi Suara
            </div>
            <div class="card-body">
                <canvas id="chartPie" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>Detail Hasil Per Kandidat
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">No Urut</th>
                        <th style="width: 100px;">Foto</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th style="width: 120px;">Suara</th>
                        <th style="width: 150px;">Persentase</th>
                        <th style="width: 100px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidates as $c): ?>
                    <tr class="<?= ($winner && $c['id'] == $winner['id'] && $c['jumlah_suara'] > 0) ? 'table-success' : '' ?>">
                        <td><strong><?= $c['nomor_urut'] ?></strong></td>
                        <td>
                            <?php if ($c['foto']): ?>
                                <img src="../uploads/kandidat/<?= $c['foto'] ?>" alt="<?= htmlspecialchars($c['nama']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.375rem;">
                            <?php else: ?>
                                <div class="candidate-img-placeholder" style="width: 50px; height: 50px; font-size: 1.25rem; border-radius: 0.375rem;">
                                    <i class="bi bi-person"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($c['nama']) ?></strong>
                            <?php if ($winner && $c['id'] == $winner['id'] && $c['jumlah_suara'] > 0): ?>
                                <span class="badge badge-success ms-2"><i class="bi bi-trophy me-1"></i>Pemenang</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($c['kelas']) ?></td>
                        <td><strong><?= $c['jumlah_suara'] ?></strong></td>
                        <td>
                            <div class="progress" style="height: 0.5rem;">
                                <div class="progress-bar" role="progressbar" style="width: <?= $c['persentase'] ?>%" aria-valuenow="<?= $c['persentase'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted"><?= $c['persentase'] ?>%</small>
                        </td>
                        <td>
                            <?php if ($c['jumlah_suara'] > 0): ?>
                                <span class="badge badge-success">Masuk</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">0 Suara</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($candidates)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data kandidat</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Total Suara Masuk: <strong><?= $totalSuara ?></strong></small>
            <a href="pengaturan.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-gear me-1"></i> Kelola Status Pemilihan
            </a>
        </div>
    </div>
</div>

<?php if ($statusPemilihan === 'ditutup'): ?>
<script>
const chartLabels = <?= json_encode($chartLabels) ?>;
const chartData = <?= json_encode($chartData) ?>;
const chartColors = <?= json_encode($chartColors) ?>;

// Bar Chart
new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Jumlah Suara',
            data: chartData,
            backgroundColor: chartColors.slice(0, chartData.length),
            borderColor: chartColors.slice(0, chartData.length).map(c => c.replace('0.8', '1')),
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = chartData.reduce((a, b) => a + b, 0);
                        const percent = total > 0 ? ((context.raw / total) * 100).toFixed(1) : 0;
                        return `Suara: ${context.raw} (${percent}%)`;
                    }
                }
            }
        },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

// Pie Chart
new Chart(document.getElementById('chartPie'), {
    type: 'doughnut',
    data: {
        labels: chartLabels,
        datasets: [{
            data: chartData,
            backgroundColor: chartColors.slice(0, chartData.length),
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = chartData.reduce((a, b) => a + b, 0);
                        const percent = total > 0 ? ((context.raw / total) * 100).toFixed(1) : 0;
                        return `${context.label}: ${context.raw} suara (${percent}%)`;
                    }
                }
            }
        },
        cutout: '60%'
    }
});
</script>
<?php endif; ?>

<?php require_once 'footer.php'; ?>