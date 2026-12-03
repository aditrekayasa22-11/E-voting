<?php
/**
 * Bootstrap admin: session, database, auth guard, and shared statistics.
 * This file must not produce any output so pages can still send redirects.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login_admin.php');
    exit;
}

// Get election status
$stmt = $pdo->query("SELECT status_pemilihan FROM settings WHERE id = 1");
$setting = $stmt->fetch();
$statusPemilihan = $setting['status_pemilihan'] ?? 'dibuka';
$isElectionOpen = $statusPemilihan === 'dibuka';

// Get stats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM voters");
$totalPemilih = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM voters WHERE status_memilih = 1");
$sudahMemilih = $stmt->fetch()['total'];

$belumMemilih = $totalPemilih - $sudahMemilih;

$stmt = $pdo->query("SELECT COUNT(*) as total FROM votes");
$totalSuara = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM candidates");
$totalKandidat = $stmt->fetch()['total'];

$persentase = $totalPemilih > 0 ? round(($sudahMemilih / $totalPemilih) * 100, 1) : 0;

// Active menu
$currentPage = basename($_SERVER['PHP_SELF']);
$adminUsername = $_SESSION['admin_username'] ?? 'admin';
$adminInitial = strtoupper(substr($adminUsername, 0, 1));
