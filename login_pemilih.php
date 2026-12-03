<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['voter_id'])) {
    header('Location: pemilih/kandidat.php');
    exit;
}

$error = '';
$activeTab = 'token';

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'already_voted') {
        $error = 'Anda sudah menggunakan hak pilih.';
    } elseif ($_GET['error'] === 'closed') {
        $error = 'Pemilihan sudah ditutup.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginType = $_POST['login_type'] ?? 'token';
    
    if ($loginType === 'token') {
        $activeTab = 'token';
        $token = trim(strtoupper($_POST['token'] ?? ''));
        
        if ($token) {
            $stmt = $pdo->prepare("SELECT * FROM voters WHERE token = ?");
            $stmt->execute([$token]);
            $voter = $stmt->fetch();
            
            if ($voter) {
                if ($voter['status_memilih'] == 1) {
                    $error = 'Anda sudah menggunakan hak pilih.';
                } else {
                    $_SESSION['voter_id'] = $voter['id'];
                    $_SESSION['voter_nama'] = $voter['nama'];
                    $_SESSION['voter_kelas'] = $voter['kelas'];
                    $_SESSION['voter_welcome'] = true;
                    header('Location: pemilih/kandidat.php');
                    exit;
                }
            } else {
                $error = 'Token tidak terdaftar!';
            }
        } else {
            $error = 'Token wajib diisi!';
        }
    } elseif ($loginType === 'rfid') {
        $activeTab = 'rfid';
        $rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));
        
        if ($rfid_uid) {
            $stmt = $pdo->prepare("SELECT * FROM voters WHERE rfid_uid = ?");
            $stmt->execute([$rfid_uid]);
            $voter = $stmt->fetch();
            
            if ($voter) {
                if ($voter['status_memilih'] == 1) {
                    $error = 'Anda sudah menggunakan hak pilih.';
                } else {
                    $_SESSION['voter_id'] = $voter['id'];
                    $_SESSION['voter_nama'] = $voter['nama'];
                    $_SESSION['voter_kelas'] = $voter['kelas'];
                    $_SESSION['voter_welcome'] = true;
                    header('Location: pemilih/kandidat.php');
                    exit;
                }
            } else {
                $error = 'Kartu RFID tidak terdaftar!';
            }
        } else {
            $error = 'UID RFID wajib diisi!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pemilih - E-Voting</title>
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-header">
            <img src="assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" class="login-logo">
            <h1>E-Voting Ketua Organisasi</h1>
            <p class="login-school">SMK PGRI 2 Ponorogo</p>
            <p>Masuk untuk memberikan suara Anda</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <ul class="nav nav-tabs" id="loginTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeTab === 'token' ? 'active' : '' ?>" id="token-tab" data-bs-toggle="tab" data-bs-target="#token" type="button" role="tab">
                    <i class="bi bi-key me-1"></i> Login Token
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $activeTab === 'rfid' ? 'active' : '' ?>" id="rfid-tab" data-bs-toggle="tab" data-bs-target="#rfid" type="button" role="tab">
                    <i class="bi bi-credit-card-2-front me-1"></i> Login RFID
                </button>
            </li>
        </ul>
        
        <div class="tab-content" id="loginTabsContent">
            <div class="tab-pane fade <?= $activeTab === 'token' ? 'show active' : '' ?>" id="token" role="tabpanel">
                <form method="POST">
                    <input type="hidden" name="login_type" value="token">
                    <div class="form-group">
                        <label class="form-label">Masukkan Token</label>
                        <input type="text" name="token" class="form-control" placeholder="Contoh: EV001A" required autofocus style="text-transform: uppercase;">
                        <div class="form-text">Token diberikan oleh panitia pemilihan</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">Masuk dengan Token</button>
                </form>
            </div>
            
            <div class="tab-pane fade <?= $activeTab === 'rfid' ? 'show active' : '' ?>" id="rfid" role="tabpanel">
                <form method="POST">
                    <input type="hidden" name="login_type" value="rfid">
                    <div class="form-group">
                        <label class="form-label">Scan Kartu RFID</label>
                        <input type="text" name="rfid_uid" class="form-control rfid-input" placeholder="Tempelkan kartu RFID..." required autofocus autocomplete="off" spellcheck="false">
                        <div class="form-text">Pastikan kursor berada di kotak input, lalu tempelkan kartu RFID</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">Masuk dengan RFID</button>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-3 d-flex justify-content-center gap-3">
            <a href="index.php" class="text-muted small"><i class="bi bi-arrow-left"></i> Beranda</a>
            <a href="login_admin.php" class="text-muted small">Login Admin →</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        // Auto-focus RFID input when tab is shown
        document.getElementById('rfid-tab').addEventListener('shown.bs.tab', function() {
            document.querySelector('input[name="rfid_uid"]').focus();
        });
    </script>
</body>
</html>