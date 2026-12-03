<?php
$pageTitle = 'Dashboard';
require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-lg-12">
        <h2 class="mb-0">Dashboard</h2>
        <p class="text-muted">Ringkasan statistik pemilihan</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon bg-primary"><i class="bi bi-people"></i></div>
            <div class="stat-value"><?= $totalPemilih ?></div>
            <div class="stat-label">Total Pemilih</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon bg-success"><i class="bi bi-check-circle"></i></div>
            <div class="stat-value"><?= $sudahMemilih ?></div>
            <div class="stat-label">Sudah Memilih</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon bg-warning"><i class="bi bi-clock"></i></div>
            <div class="stat-value"><?= $belumMemilih ?></div>
            <div class="stat-label">Belum Memilih</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon bg-info"><i class="bi bi-check2-square"></i></div>
            <div class="stat-value"><?= $totalSuara ?></div>
            <div class="stat-label">Total Suara Masuk</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2"></i>Partisipasi Pemilihan
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Persentase partisipasi</span>
                    <span class="fw-bold text-primary fs-5"><?= $persentase ?>%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: <?= $persentase ?>%" aria-valuenow="<?= $persentase ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="row text-center mt-3">
                    <div class="col-6">
                        <div class="text-success fw-bold"><?= $sudahMemilih ?></div>
                        <div class="text-muted small">Sudah memilih</div>
                    </div>
                    <div class="col-6">
                        <div class="text-warning fw-bold"><?= $belumMemilih ?></div>
                        <div class="text-muted small">Belum memilih</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-toggle-on me-2"></i>Status Pemilihan</span>
                <span class="badge badge-<?= $statusPemilihan === 'dibuka' ? 'success' : 'danger' ?>">
                    <?= ucfirst($statusPemilihan) ?>
                </span>
            </div>
            <div class="card-body">
                <p class="mb-3">Status pemilihan saat ini: <strong><?= $statusPemilihan === 'dibuka' ? 'DIBUKA' : 'DITUTUP' ?></strong></p>
                <a href="pengaturan.php" class="btn btn-primary">
                    <i class="bi bi-gear me-1"></i> Kelola Status Pemilihan
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="kandidat.php" class="btn btn-outline-primary w-100 p-3">
                            <i class="bi bi-person-plus d-block fs-4 mb-2"></i>
                            Kelola Kandidat
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="pemilih.php" class="btn btn-outline-success w-100 p-3">
                            <i class="bi bi-people d-block fs-4 mb-2"></i>
                            Kelola Pemilih
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="buat_token.php" class="btn btn-outline-info w-100 p-3">
                            <i class="bi bi-key d-block fs-4 mb-2"></i>
                            Generate Token
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="hasil.php" class="btn btn-outline-warning w-100 p-3">
                            <i class="bi bi-trophy d-block fs-4 mb-2"></i>
                            Lihat Hasil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>