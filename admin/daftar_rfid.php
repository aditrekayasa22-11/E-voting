<?php
$pageTitle = 'Daftar RFID';
require_once 'init.php';

$page = max(1, (int)($_POST['page'] ?? $_GET['page'] ?? 1));
$perPage = 10;

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add_rfid') {
            $rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));
            $voter_id = (int)($_POST['voter_id'] ?? 0);
            
            if ($rfid_uid && $voter_id) {
                try {
                    $stmt = $pdo->prepare("UPDATE voters SET rfid_uid = ? WHERE id = ?");
                    $stmt->execute([$rfid_uid, $voter_id]);
                    $message = 'RFID UID berhasil dihubungkan ke pemilih!';
                    $messageType = 'success';
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = 'RFID UID sudah digunakan oleh pemilih lain!';
                    } else {
                        $message = 'Gagal menyimpan: ' . $e->getMessage();
                    }
                    $messageType = 'danger';
                }
            } else {
                $message = 'RFID UID dan pemilih wajib dipilih!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'remove_rfid') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("UPDATE voters SET rfid_uid = NULL WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'RFID UID berhasil dihapus dari pemilih!';
                $messageType = 'success';
            }
        } elseif ($_POST['action'] === 'scan_rfid') {
            $rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));
            
            if ($rfid_uid) {
                $stmt = $pdo->prepare("SELECT * FROM voters WHERE rfid_uid = ?");
                $stmt->execute([$rfid_uid]);
                $voter = $stmt->fetch();
                
                if ($voter) {
                    $message = "RFID UID {$rfid_uid} sudah terdaftar untuk: {$voter['nama']} ({$voter['kelas']}) - Token: {$voter['token']}";
                    $messageType = 'warning';
                } else {
                    $message = "RFID UID {$rfid_uid} BELUM terdaftar. Silakan hubungkan ke pemilih di bawah.";
                    $messageType = 'info';
                    $_SESSION['scanned_rfid'] = $rfid_uid;
                }
            } else {
                $message = 'RFID UID wajib diisi!';
                $messageType = 'danger';
            }
        }
    }
    
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $messageType;
        header('Location: daftar_rfid.php?page=' . $page);
        exit;
    }
}

// Get voters without RFID
$stmt = $pdo->query("SELECT * FROM voters WHERE rfid_uid IS NULL ORDER BY nama ASC");
$votersWithoutRfid = $stmt->fetchAll();

// Get voters with RFID (paginated)
$totalWithRfid = (int)$pdo->query("SELECT COUNT(*) FROM voters WHERE rfid_uid IS NOT NULL")->fetchColumn();
$totalPages = max(1, (int)ceil($totalWithRfid / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM voters WHERE rfid_uid IS NOT NULL ORDER BY nama ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$votersWithRfid = $stmt->fetchAll();

$startItem = $totalWithRfid > 0 ? $offset + 1 : 0;
$endItem = min($offset + $perPage, $totalWithRfid);
$windowStart = max(1, $page - 2);
$windowEnd = min($totalPages, $page + 2);

$scannedRfid = $_SESSION['scanned_rfid'] ?? '';
unset($_SESSION['scanned_rfid']);

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-lg-12">
        <h2 class="mb-0">Kelola RFID UID</h2>
        <p class="text-muted">Hubungkan kartu RFID ke data pemilih</p>
    </div>
</div>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-<?= $_SESSION['flash_type'] ?? 'success' ?> alert-dismissible fade show">
        <?= $_SESSION['flash_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
<?php endif; ?>

<!-- Scan RFID Card -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-credit-card-2-front me-2"></i>Scan Kartu RFID
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="scan_rfid">
            <input type="hidden" name="page" value="<?= $page ?>">
            <div class="col-md-8">
                <label class="form-label">Tempelkan Kartu RFID</label>
                <input type="text" name="rfid_uid" class="form-control rfid-input" placeholder="Tempelkan kartu RFID di sini..." required autofocus autocomplete="off" spellcheck="false" value="<?= htmlspecialchars($scannedRfid) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Cek RFID
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Hubungkan RFID ke Pemilih -->
<?php if (!empty($votersWithoutRfid)): ?>
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-link-45deg me-2"></i>Hubungkan RFID ke Pemilih (<?= count($votersWithoutRfid) ?> pemilih belum punya RFID)
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="add_rfid">
            <input type="hidden" name="page" value="<?= $page ?>">
            <div class="col-md-5">
                <label class="form-label">RFID UID <span class="text-danger">*</span></label>
                <input type="text" name="rfid_uid" class="form-control rfid-input" placeholder="Scan kartu RFID" required autofocus autocomplete="off" spellcheck="false" value="<?= htmlspecialchars($scannedRfid) ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Pilih Pemilih <span class="text-danger">*</span></label>
                <select name="voter_id" class="form-select" required>
                    <option value="">-- Pilih Pemilih --</option>
                    <?php foreach ($votersWithoutRfid as $v): ?>
                    <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['nama']) ?> (<?= htmlspecialchars($v['kelas']) ?>) - Token: <?= htmlspecialchars($v['token']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-link me-1"></i> Hubungkan
                </button>
            </div>
        </form>
    </div>
</div>
<?php else: ?>
<div class="alert alert-success mb-4">
    <i class="bi bi-check-circle me-2"></i>Semua pemilih sudah memiliki RFID UID.
</div>
<?php endif; ?>

<!-- Daftar Pemilih dengan RFID -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-list-check me-2"></i>Pemilih yang Sudah Memiliki RFID (<?= $totalWithRfid ?>)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Token</th>
                        <th>RFID UID</th>
                        <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($votersWithRfid as $v): ?>
                    <tr>
                        <td><?= htmlspecialchars($v['nama']) ?></td>
                        <td><?= htmlspecialchars($v['kelas']) ?></td>
                        <td><code><?= htmlspecialchars($v['token']) ?></code></td>
                        <td><code><?= htmlspecialchars($v['rfid_uid']) ?></code></td>
                        <td>
                            <?php if ($v['status_memilih'] == 1): ?>
                                <span class="badge badge-success">Sudah Memilih</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Belum Memilih</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" onclick="removeRfid(<?= $v['id'] ?>, '<?= htmlspecialchars($v['nama']) ?>', '<?= htmlspecialchars($v['rfid_uid']) ?>')">
                                <i class="bi bi-unlink"></i> Lepas
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($votersWithRfid)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada pemilih dengan RFID</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalWithRfid > 0): ?>
        <div class="table-pagination">
            <div class="pagination-info">
                Menampilkan <strong><?= $startItem ?>&ndash;<?= $endItem ?></strong> dari <strong><?= $totalWithRfid ?></strong> pemilih
            </div>
            <nav aria-label="Navigasi halaman RFID">
                <ul class="pagination">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= max(1, $page - 1) ?>" aria-label="Halaman sebelumnya" <?= $page <= 1 ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>

                    <?php if ($windowStart > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=1">1</a></li>
                        <?php if ($windowStart > 2): ?>
                            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php for ($i = $windowStart; $i <= $windowEnd; $i++): ?>
                        <?php if ($i === $page): ?>
                            <li class="page-item active" aria-current="page"><span class="page-link"><?= $i ?></span></li>
                        <?php else: ?>
                            <li class="page-item"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($windowEnd < $totalPages): ?>
                        <?php if ($windowEnd < $totalPages - 1): ?>
                            <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
                        <?php endif; ?>
                        <li class="page-item"><a class="page-link" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a></li>
                    <?php endif; ?>

                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= min($totalPages, $page + 1) ?>" aria-label="Halaman berikutnya" <?= $page >= $totalPages ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Remove RFID -->
<div class="modal fade" id="modalRemoveRfid" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formRemoveRfid">
                <input type="hidden" name="action" value="remove_rfid">
                <input type="hidden" name="page" value="<?= $page ?>">
                <input type="hidden" name="id" id="remove_id">
                <div class="modal-header">
                    <h5 class="modal-title">Lepas RFID UID</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin melepas RFID UID <strong id="remove_rfid"></strong> dari pemilih <strong id="remove_nama"></strong>?</p>
                    <p class="text-warning small">Pemilih akan bisa login hanya dengan token.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Lepas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function removeRfid(id, nama, rfid) {
    document.getElementById('remove_id').value = id;
    document.getElementById('remove_nama').textContent = nama;
    document.getElementById('remove_rfid').textContent = rfid;
    new bootstrap.Modal(document.getElementById('modalRemoveRfid')).show();
}
</script>

<?php require_once 'footer.php'; ?>