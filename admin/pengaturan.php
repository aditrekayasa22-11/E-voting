<?php
$pageTitle = 'Pengaturan Pemilihan';
require_once 'init.php';

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $status = $_POST['status_pemilihan'] ?? 'dibuka';
        if (in_array($status, ['dibuka', 'ditutup'])) {
            $stmt = $pdo->prepare("UPDATE settings SET status_pemilihan = ? WHERE id = 1");
            $stmt->execute([$status]);
            $message = 'Status pemilihan berhasil diperbarui!';
            $messageType = 'success';
            $statusPemilihan = $status;
        } else {
            $message = 'Status tidak valid!';
            $messageType = 'danger';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'reset_all') {
        // Reset all voters status
        $stmt = $pdo->prepare("UPDATE voters SET status_memilih = 0");
        $stmt->execute();
        
        // Delete all votes
        $stmt = $pdo->prepare("DELETE FROM votes");
        $stmt->execute();
        
        // Reset election status to open
        $stmt = $pdo->prepare("UPDATE settings SET status_pemilihan = 'dibuka' WHERE id = 1");
        $stmt->execute();
        
        $message = 'Semua data pemilihan direset! Semua pemilih bisa memilih kembali.';
        $messageType = 'success';
        $statusPemilihan = 'dibuka';
    }
    
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $messageType;
        header('Location: pengaturan.php');
        exit;
    }
}

// Get current status
$stmt = $pdo->query("SELECT status_pemilihan FROM settings WHERE id = 1");
$setting = $stmt->fetch();
$statusPemilihan = $setting['status_pemilihan'];

// Get stats for confirmation
$stmt = $pdo->query("SELECT COUNT(*) as total FROM voters");
$totalPemilih = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM voters WHERE status_memilih = 1");
$sudahMemilih = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM votes");
$totalSuara = $stmt->fetch()['total'];

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-lg-12">
        <h2 class="mb-0">Pengaturan Pemilihan</h2>
        <p class="text-muted">Kelola status buka/tutup pemilihan dan reset data</p>
    </div>
</div>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-<?= $_SESSION['flash_type'] ?? 'success' ?> alert-dismissible fade show">
        <?= $_SESSION['flash_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-toggle-on me-2"></i>Status Pemilihan
            </div>
            <div class="card-body">
                <div class="mb-4 p-4 text-center rounded" style="background: <?= $statusPemilihan === 'dibuka' ? '#e7f0fe' : '#fdeaea' ?>;">
                    <i class="bi bi-<?= $statusPemilihan === 'dibuka' ? 'unlock' : 'lock' ?> fs-1" style="color: <?= $statusPemilihan === 'dibuka' ? '#2c7be5' : '#e63757' ?>;"></i>
                    <h3 class="mt-2" style="color: <?= $statusPemilihan === 'dibuka' ? '#2c7be5' : '#e63757' ?>;">
                        <?= $statusPemilihan === 'dibuka' ? 'PEMILIHAN DIBUKA' : 'PEMILIHAN DITUTUP' ?>
                    </h3>
                    <p class="text-muted mb-0">
                        <?= $statusPemilihan === 'dibuka' 
                            ? 'Pemilih dapat masuk dan memberikan suara.' 
                            : 'Pemilih TIDAK dapat masuk bilik suara. Hasil dapat dilihat di menu Hasil.' ?>
                    </p>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="action" value="update_status">
                    <div class="form-group">
                        <label class="form-label">Ubah Status</label>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_pemilihan" value="dibuka" id="statusBuka" <?= $statusPemilihan === 'dibuka' ? 'checked' : '' ?> required>
                                    <label class="form-check-label fw-bold text-success" for="statusBuka">
                                        <i class="bi bi-unlock me-1"></i> Buka Pemilihan
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status_pemilihan" value="ditutup" id="statusTutup" <?= $statusPemilihan === 'ditutup' ? 'checked' : '' ?> required>
                                    <label class="form-check-label fw-bold text-danger" for="statusTutup">
                                        <i class="bi bi-lock me-1"></i> Tutup Pemilihan
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Statistik Saat Ini
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="stat-value text-primary"><?= $totalPemilih ?></div>
                        <div class="text-muted small">Total Pemilih</div>
                    </div>
                    <div class="col-4">
                        <div class="stat-value text-success"><?= $sudahMemilih ?></div>
                        <div class="text-muted small">Sudah Memilih</div>
                    </div>
                    <div class="col-4">
                        <div class="stat-value text-info"><?= $totalSuara ?></div>
                        <div class="text-muted small">Total Suara</div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <a href="hasil.php" class="btn btn-outline-primary">
                        <i class="bi bi-graph-up me-1"></i> Lihat Hasil Quick Count
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-arrow-clockwise me-2"></i>Reset Seluruh Data Pemilihan
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Perhatian!</h5>
                    <p class="mb-0">Tindakan ini akan:</p>
                    <ul class="mb-0 mt-2">
                        <li>Mereset status <strong>SEMUA pemilih</strong> menjadi "Belum Memilih"</li>
                        <li>Menghapus <strong>SEMUA suara</strong> yang sudah masuk</li>
                        <li>Mengubah status pemilihan menjadi <strong>DIBUKA</strong></li>
                    </ul>
                    <p class="text-danger fw-bold mt-2 mb-0">Tindakan ini TIDAK DAPAT DIBATALKAN!</p>
                </div>
                
                <form method="POST" onsubmit="return confirm('PERINGATAN: Ini akan menghapus SEMUA suara dan mereset status semua pemilih. Yakin ingin melanjutkan?')">
                    <input type="hidden" name="action" value="reset_all">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Reset Semua Data Pemilihan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>