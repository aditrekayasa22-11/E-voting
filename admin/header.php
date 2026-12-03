<?php
require_once __DIR__ . '/init.php';

$mainMenu = [
    ['dashboard.php', 'Dashboard', 'bi-grid-1x2-fill', null],
];
$dataMenu = [
    ['kandidat.php', 'Kandidat', 'bi-people-fill', $totalKandidat],
    ['pemilih.php', 'Pemilih', 'bi-person-check-fill', $totalPemilih],
    ['buat_token.php', 'Token', 'bi-key-fill', null],
    ['daftar_rfid.php', 'RFID', 'bi-credit-card-2-front-fill', null],
];
$systemMenu = [
    ['hasil.php', 'Hasil', 'bi-bar-chart-line-fill', null],
    ['pengaturan.php', 'Pengaturan', 'bi-gear-fill', null],
];

function renderSidebarMenu(array $items, string $currentPage): void
{
    foreach ($items as [$file, $label, $icon, $badge]) {
        $active = $currentPage === $file ? ' active' : '';
        echo '<a href="' . htmlspecialchars($file) . '" class="sidebar-link' . $active . '">';
        echo '<i class="bi ' . htmlspecialchars($icon) . '"></i>';
        echo '<span>' . htmlspecialchars($label) . '</span>';
        if ($badge !== null) {
            echo '<span class="sidebar-badge">' . (int) $badge . '</span>';
        }
        echo '</a>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel') ?> - E-Voting</title>
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="dashboard.php" class="sidebar-brand">
            <span class="brand-logo brand-logo-img"><img src="../assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo"></span>
            <span class="brand-text">
                <span class="brand-name">E-Voting</span>
                <span class="brand-sub">Admin Panel</span>
            </span>
        </a>

        <div class="sidebar-scroll">
            <div class="sidebar-section">Menu Utama</div>
            <nav class="sidebar-nav">
                <?php renderSidebarMenu($mainMenu, $currentPage); ?>
            </nav>

            <div class="sidebar-section">Manajemen Data</div>
            <nav class="sidebar-nav">
                <?php renderSidebarMenu($dataMenu, $currentPage); ?>
            </nav>

            <div class="sidebar-section">Hasil &amp; Sistem</div>
            <nav class="sidebar-nav">
                <?php renderSidebarMenu($systemMenu, $currentPage); ?>
            </nav>

            <div class="sidebar-progress">
                <div class="sidebar-progress-head">
                    <span>Partisipasi Pemilih</span>
                    <strong><?= $persentase ?>%</strong>
                </div>
                <div class="sidebar-progress-bar">
                    <span style="width: <?= $persentase ?>%"></span>
                </div>
                <div class="sidebar-progress-meta"><?= $sudahMemilih ?> dari <?= $totalPemilih ?> pemilih</div>
            </div>

            <div class="sidebar-status <?= $isElectionOpen ? 'is-open' : 'is-closed' ?>">
                <div class="sidebar-status-head">
                    <span class="status-dot"></span>
                    <span>Pemilihan <?= $isElectionOpen ? 'Dibuka' : 'Ditutup' ?></span>
                </div>
                <p><?= $isElectionOpen ? 'Pemilih dapat masuk ke bilik suara.' : 'Bilik suara ditutup sementara.' ?></p>
                <a href="pengaturan.php">Kelola status <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar"><?= htmlspecialchars($adminInitial) ?></div>
            <div class="user-info">
                <span class="user-name"><?= htmlspecialchars($adminUsername) ?></span>
                <span class="user-role">Administrator</span>
            </div>
            <a href="../logout.php" class="user-logout" title="Keluar dari akun">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-breadcrumb">
                    <span class="crumb-root">SMK PGRI 2 Ponorogo</span>
                    <i class="bi bi-chevron-right"></i>
                    <span class="crumb-current"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></span>
                </div>
            </div>
            <div class="topbar-right">
                <span class="election-pill <?= $isElectionOpen ? 'is-open' : 'is-closed' ?>">
                    <span class="status-dot"></span>
                    <?= $isElectionOpen ? 'Pemilihan Dibuka' : 'Pemilihan Ditutup' ?>
                </span>
                <span class="topbar-date">
                    <i class="bi bi-calendar3"></i>
                    <?= date('d M Y') ?>
                </span>
            </div>
        </header>

        <main class="admin-content">
            <?php if (isset($_SESSION['flash_message'])): ?>
                <?php
                $flashType = $_SESSION['flash_type'] ?? 'success';
                $flashIcons = [
                    'success' => 'bi-check-circle-fill',
                    'danger' => 'bi-exclamation-triangle-fill',
                    'warning' => 'bi-exclamation-circle-fill',
                    'info' => 'bi-info-circle-fill',
                ];
                $flashIcon = $flashIcons[$flashType] ?? 'bi-info-circle-fill';
                ?>
                <div class="alert alert-<?= htmlspecialchars($flashType) ?> alert-dismissible fade show admin-alert">
                    <i class="bi <?= $flashIcon ?>"></i>
                    <span><?= htmlspecialchars($_SESSION['flash_message']) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
                <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
            <?php endif; ?>
