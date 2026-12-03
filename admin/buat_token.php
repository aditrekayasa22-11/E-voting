<?php
$pageTitle = 'Generate Token';
require_once 'init.php';

$message = '';
$messageType = 'success';
$generatedTokens = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'generate') {
            $count = (int)($_POST['count'] ?? 0);
            $prefix = trim(strtoupper($_POST['prefix'] ?? 'EV'));
            
            if ($count > 0 && $count <= 500) {
                $tokens = [];
                $usedTokens = [];
                
                // Get existing tokens
                $stmt = $pdo->query("SELECT token FROM voters");
                foreach ($stmt->fetchAll() as $row) {
                    $usedTokens[] = $row['token'];
                }
                
                $attempts = 0;
                while (count($tokens) < $count && $attempts < $count * 10) {
                    $num = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                    $letter = chr(rand(65, 90));
                    $token = $prefix . $num . $letter;
                    
                    if (!in_array($token, $usedTokens) && !in_array($token, $tokens)) {
                        $tokens[] = $token;
                        $usedTokens[] = $token;
                    }
                    $attempts++;
                }
                
                if (count($tokens) === $count) {
                    $generatedTokens = $tokens;
                    $message = "Berhasil generate {$count} token!";
                    $messageType = 'success';
                } else {
                    $message = 'Gagal generate token unik yang cukup. Coba dengan jumlah lebih sedikit.';
                    $messageType = 'danger';
                }
            } else {
                $message = 'Jumlah token harus antara 1-500!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'save_tokens') {
            $tokensRaw = $_POST['tokens'] ?? '';
            $tokens = is_array($tokensRaw)
                ? $tokensRaw
                : array_values(array_filter(array_map('trim', explode(',', $tokensRaw))));
            $kelas = trim($_POST['kelas'] ?? '');
            $prefix = trim($_POST['prefix'] ?? '');
            
            if (!empty($tokens) && $kelas) {
                $saved = 0;
                $errors = [];
                
                foreach ($tokens as $index => $token) {
                    $token = trim(strtoupper($token));
                    if ($token) {
                        $nama = $prefix . ' ' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
                        try {
                            $stmt = $pdo->prepare("INSERT INTO voters (nama, kelas, token) VALUES (?, ?, ?)");
                            $stmt->execute([$nama, $kelas, $token]);
                            $saved++;
                        } catch (PDOException $e) {
                            $errors[] = "Token {$token}: " . ($e->getCode() == 23000 ? 'Sudah digunakan' : $e->getMessage());
                        }
                    }
                }
                
                if ($saved > 0) {
                    $message = "Berhasil menyimpan {$saved} pemilih dengan token!";
                    $messageType = 'success';
                }
                if (!empty($errors)) {
                    $message .= " Error: " . implode(', ', $errors);
                    $messageType = 'warning';
                }
            } else {
                $message = 'Token dan kelas wajib diisi!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'add_manual') {
            $token = trim(strtoupper($_POST['token'] ?? ''));
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));
            
            if ($token && $nama && $kelas) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO voters (nama, kelas, token, rfid_uid) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$nama, $kelas, $token, $rfid_uid ?: null]);
                    $message = 'Token manual berhasil ditambahkan!';
                    $messageType = 'success';
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $message = 'Token atau RFID UID sudah digunakan!';
                    } else {
                        $message = 'Gagal menambahkan: ' . $e->getMessage();
                    }
                    $messageType = 'danger';
                }
            } else {
                $message = 'Token, nama, dan kelas wajib diisi!';
                $messageType = 'danger';
            }
        }
    }
    
    if ($message && $_POST['action'] !== 'generate') {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $messageType;
        header('Location: buat_token.php');
        exit;
    }
}

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-lg-12">
        <h2 class="mb-0">Generate & Kelola Token</h2>
        <p class="text-muted">Buat token unik untuk pemilih secara otomatis atau manual</p>
    </div>
</div>

<?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-<?= $_SESSION['flash_type'] ?? 'success' ?> alert-dismissible fade show">
        <?= $_SESSION['flash_message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
<?php endif; ?>

<?php if (!empty($generatedTokens)): ?>
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-key me-2"></i>Token yang Dihasilkan (<?= count($generatedTokens) ?>)</h5>
        <button class="btn btn-sm btn-success" onclick="copyAllTokens()">
            <i class="bi bi-clipboard me-1"></i> Salin Semua
        </button>
    </div>
    <div class="card-body">
        <form method="POST" id="formSaveTokens">
            <input type="hidden" name="action" value="save_tokens">
            <input type="hidden" name="tokens" id="tokensInput" value="<?= htmlspecialchars(implode(',', $generatedTokens)) ?>">
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kelas untuk Token Ini <span class="text-danger">*</span></label>
                    <input type="text" name="kelas" class="form-control" required placeholder="Contoh: X IPA 1">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Prefix Nama</label>
                    <input type="text" name="prefix" class="form-control" value="Pemilih" placeholder="Contoh: Pemilih">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Daftar Token</label>
                <textarea class="form-control" rows="8" readonly style="font-family: monospace; font-size: 0.8rem;"><?= implode("\n", $generatedTokens) ?></textarea>
                <div class="form-text">Token akan disimpan dengan nama otomatis: "Prefix + Nomor Urut"</div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Semua ke Database
            </button>
            <button type="button" class="btn btn-secondary ms-2" onclick="copyAllTokens()">
                <i class="bi bi-clipboard me-1"></i> Salin ke Clipboard
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-magic me-2"></i>Generate Token Otomatis
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="generate">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Token <span class="text-danger">*</span></label>
                            <input type="number" name="count" class="form-control" required min="1" max="500" value="10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prefix Token</label>
                            <input type="text" name="prefix" class="form-control" value="EV" maxlength="5" style="text-transform: uppercase;">
                            <div class="form-text">Contoh: EV → EV0001A, EV0002B</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-magic me-1"></i> Generate Token
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>Tambah Token Manual
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add_manual">
                    <div class="form-group">
                        <label class="form-label">Token <span class="text-danger">*</span></label>
                        <input type="text" name="token" class="form-control" required placeholder="Contoh: EV001A" style="text-transform: uppercase;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="kelas" class="form-control" required placeholder="Contoh: X IPA 1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">RFID UID (opsional)</label>
                                <input type="text" name="rfid_uid" class="form-control rfid-input" placeholder="Scan kartu RFID">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Token
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-list-ul me-2"></i>Daftar Token Tersimpan
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Token</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>RFID UID</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT token, nama, kelas, rfid_uid, status_memilih FROM voters ORDER BY token ASC");
                    $tokens = $stmt->fetchAll();
                    foreach ($tokens as $t): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($t['token']) ?></code></td>
                        <td><?= htmlspecialchars($t['nama']) ?></td>
                        <td><?= htmlspecialchars($t['kelas']) ?></td>
                        <td><?= $t['rfid_uid'] ? '<code>' . htmlspecialchars($t['rfid_uid']) . '</code>' : '<span class="text-muted">-</span>' ?></td>
                        <td>
                            <?php if ($t['status_memilih'] == 1): ?>
                                <span class="badge badge-success">Sudah Memilih</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Belum Memilih</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($tokens)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada token tersimpan</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function copyAllTokens() {
    const textarea = document.querySelector('textarea[readonly]');
    if (textarea) {
        navigator.clipboard.writeText(textarea.value).then(() => {
            alert('Token berhasil disalin ke clipboard!');
        });
    }
}
</script>

<?php require_once 'footer.php'; ?>