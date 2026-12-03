<?php
$pageTitle = 'Kelola Pemilih';
require_once 'init.php';

$page = max(1, (int)($_POST['page'] ?? $_GET['page'] ?? 1));
$perPage = 10;

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $token = trim(strtoupper($_POST['token'] ?? ''));
            $rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));
            
            if ($nama && $kelas && $token) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO voters (nama, kelas, token, rfid_uid) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$nama, $kelas, $token, $rfid_uid ?: null]);
                    $message = 'Pemilih berhasil ditambahkan!';
                    $messageType = 'success';
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = 'Token atau RFID UID sudah digunakan!';
                    } else {
                        $message = 'Gagal menambahkan pemilih: ' . $e->getMessage();
                    }
                    $messageType = 'danger';
                }
            } else {
                $message = 'Nama, kelas, dan token wajib diisi!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $token = trim(strtoupper($_POST['token'] ?? ''));
            $rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));
            
            if ($id && $nama && $kelas && $token) {
                try {
                    $stmt = $pdo->prepare("UPDATE voters SET nama = ?, kelas = ?, token = ?, rfid_uid = ? WHERE id = ?");
                    $stmt->execute([$nama, $kelas, $token, $rfid_uid ?: null, $id]);
                    $message = 'Pemilih berhasil diperbarui!';
                    $messageType = 'success';
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = 'Token atau RFID UID sudah digunakan!';
                    } else {
                        $message = 'Gagal memperbarui pemilih: ' . $e->getMessage();
                    }
                    $messageType = 'danger';
                }
            } else {
                $message = 'Semua field wajib diisi!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("DELETE FROM voters WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Pemilih berhasil dihapus!';
                $messageType = 'success';
            }
        } elseif ($_POST['action'] === 'reset_status') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                // Hapus suara lama agar pemilih benar-benar bisa memilih kembali
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("DELETE FROM votes WHERE voter_id = ?");
                $stmt->execute([$id]);
                $stmt = $pdo->prepare("UPDATE voters SET status_memilih = 0 WHERE id = ?");
                $stmt->execute([$id]);
                $pdo->commit();
                $message = 'Status memilih direset ke Belum Memilih!';
                $messageType = 'success';
            }
        }
    }
    
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $messageType;
        header('Location: pemilih.php?page=' . $page);
        exit;
    }
}

$totalVoters = (int)$pdo->query("SELECT COUNT(*) FROM voters")->fetchColumn();
$totalPages = max(1, (int)ceil($totalVoters / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM voters ORDER BY nama ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$voters = $stmt->fetchAll();

$startItem = $totalVoters > 0 ? $offset + 1 : 0;
$endItem = min($offset + $perPage, $totalVoters);
$windowStart = max(1, $page - 2);
$windowEnd = min($totalPages, $page + 2);

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Kelola Pemilih</h2>
            <p class="text-muted">Tambah, edit, atau hapus data pemilih</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pemilih
        </button>
    </div>
</div>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-<?= $_SESSION['flash_type'] ?? 'success' ?> alert-dismissible fade show">
        <?= $_SESSION['flash_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
<?php endif; ?>

<div class="card">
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
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($voters as $v): ?>
                    <tr>
                        <td><?= htmlspecialchars($v['nama']) ?></td>
                        <td><?= htmlspecialchars($v['kelas']) ?></td>
                        <td><code><?= htmlspecialchars($v['token']) ?></code></td>
                        <td>
                            <?php if ($v['rfid_uid']): ?>
                                <code><?= htmlspecialchars($v['rfid_uid']) ?></code>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($v['status_memilih'] == 1): ?>
                                <span class="badge badge-success"><i class="bi bi-check-circle me-1"></i>Sudah Memilih</span>
                            <?php else: ?>
                                <span class="badge badge-warning"><i class="bi bi-clock me-1"></i>Belum Memilih</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1" onclick="editVoter(<?= htmlspecialchars(json_encode($v)) ?>)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php if ($v['status_memilih'] == 1): ?>
                                <button class="btn btn-sm btn-outline-warning me-1" onclick="resetStatus(<?= $v['id'] ?>, '<?= htmlspecialchars($v['nama']) ?>')">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </button>
                            <?php endif; ?>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteVoter(<?= $v['id'] ?>, '<?= htmlspecialchars($v['nama']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($voters)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data pemilih</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalVoters > 0): ?>
        <div class="table-pagination">
            <div class="pagination-info">
                Menampilkan <strong><?= $startItem ?>&ndash;<?= $endItem ?></strong> dari <strong><?= $totalVoters ?></strong> pemilih
            </div>
            <nav aria-label="Navigasi halaman pemilih">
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

<!-- Modal Add -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="page" value="<?= $page ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pemilih</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="kelas" class="form-control" required placeholder="Contoh: X IPA 1">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Token <span class="text-danger">*</span></label>
                        <input type="text" name="token" class="form-control" required placeholder="Contoh: EV001A" style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">RFID UID (opsional)</label>
                        <input type="text" name="rfid_uid" class="form-control rfid-input" placeholder="Scan kartu RFID atau kosongkan">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formEdit">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="page" value="<?= $page ?>">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pemilih</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="kelas" id="edit_kelas" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Token <span class="text-danger">*</span></label>
                        <input type="text" name="token" id="edit_token" class="form-control" required style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">RFID UID (opsional)</label>
                        <input type="text" name="rfid_uid" id="edit_rfid_uid" class="form-control rfid-input" placeholder="Scan kartu RFID atau kosongkan">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formDelete">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="page" value="<?= $page ?>">
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Pemilih</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus pemilih <strong id="delete_nama"></strong>?</p>
                    <p class="text-danger small">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reset Status -->
<div class="modal fade" id="modalReset" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formReset">
                <input type="hidden" name="action" value="reset_status">
                <input type="hidden" name="page" value="<?= $page ?>">
                <input type="hidden" name="id" id="reset_id">
                <div class="modal-header">
                    <h5 class="modal-title">Reset Status Memilih</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin mereset status memilih untuk <strong id="reset_nama"></strong> menjadi <strong>Belum Memilih</strong>?</p>
                    <p class="text-warning small">Ini akan memungkinkan pemilih tersebut untuk memilih kembali.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editVoter(v) {
    document.getElementById('edit_id').value = v.id;
    document.getElementById('edit_nama').value = v.nama;
    document.getElementById('edit_kelas').value = v.kelas;
    document.getElementById('edit_token').value = v.token;
    document.getElementById('edit_rfid_uid').value = v.rfid_uid || '';
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

function deleteVoter(id, nama) {
    document.getElementById('delete_id').value = id;
    document.getElementById('delete_nama').textContent = nama;
    new bootstrap.Modal(document.getElementById('modalDelete')).show();
}

function resetStatus(id, nama) {
    document.getElementById('reset_id').value = id;
    document.getElementById('reset_nama').textContent = nama;
    new bootstrap.Modal(document.getElementById('modalReset')).show();
}
</script>

<?php require_once 'footer.php'; ?>