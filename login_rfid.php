<?php
session_start();
require_once 'koneksi.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'redirect' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Metode tidak diizinkan.';
    echo json_encode($response);
    exit;
}

$rfid_uid = trim(strtoupper($_POST['rfid_uid'] ?? ''));

if (!$rfid_uid) {
    $response['message'] = 'UID RFID tidak diterima.';
    echo json_encode($response);
    exit;
}

// Check election status
$stmt = $pdo->query("SELECT status_pemilihan FROM settings WHERE id = 1");
$setting = $stmt->fetch();
if ($setting['status_pemilihan'] === 'ditutup') {
    $response['message'] = 'Pemilihan sudah ditutup.';
    echo json_encode($response);
    exit;
}

// Find voter by RFID
$stmt = $pdo->prepare("SELECT * FROM voters WHERE rfid_uid = ?");
$stmt->execute([$rfid_uid]);
$voter = $stmt->fetch();

if (!$voter) {
    $response['message'] = 'Kartu RFID tidak terdaftar!';
    echo json_encode($response);
    exit;
}

if ($voter['status_memilih'] == 1) {
    $response['message'] = 'Anda sudah menggunakan hak pilih.';
    echo json_encode($response);
    exit;
}

// Login success
$_SESSION['voter_id'] = $voter['id'];
$_SESSION['voter_nama'] = $voter['nama'];
$_SESSION['voter_kelas'] = $voter['kelas'];
$_SESSION['voter_welcome'] = true;

$response['success'] = true;
$response['message'] = 'Login RFID berhasil!';
$response['redirect'] = 'pemilih/kandidat.php';

echo json_encode($response);