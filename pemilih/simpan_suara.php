<?php
session_start();
require_once '../koneksi.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['voter_id'])) {
    $response['message'] = 'Session tidak valid. Silakan login ulang.';
    echo json_encode($response);
    exit;
}

$voterId = $_SESSION['voter_id'];
$candidateId = (int)($_POST['candidate_id'] ?? 0);

if (!$candidateId) {
    $response['message'] = 'Kandidat tidak valid.';
    echo json_encode($response);
    exit;
}

try {
    // Check election status
    $stmt = $pdo->query("SELECT status_pemilihan FROM settings WHERE id = 1");
    $setting = $stmt->fetch();
    if ($setting['status_pemilihan'] === 'ditutup') {
        $response['message'] = 'Pemilihan sudah ditutup.';
        echo json_encode($response);
        exit;
    }

    // Start transaction
    $pdo->beginTransaction();

    // Lock voter row and check status
    $stmt = $pdo->prepare("SELECT status_memilih FROM voters WHERE id = ? FOR UPDATE");
    $stmt->execute([$voterId]);
    $voter = $stmt->fetch();

    if (!$voter) {
        $pdo->rollBack();
        $response['message'] = 'Data pemilih tidak ditemukan.';
        echo json_encode($response);
        exit;
    }

    if ($voter['status_memilih'] == 1) {
        $pdo->rollBack();
        $response['message'] = 'Anda sudah menggunakan hak pilih.';
        echo json_encode($response);
        exit;
    }

    // Check candidate exists
    $stmt = $pdo->prepare("SELECT id FROM candidates WHERE id = ?");
    $stmt->execute([$candidateId]);
    if (!$stmt->fetch()) {
        $pdo->rollBack();
        $response['message'] = 'Kandidat tidak valid.';
        echo json_encode($response);
        exit;
    }

    // Insert vote (UNIQUE constraint on voter_id will prevent double voting)
    $stmt = $pdo->prepare("INSERT INTO votes (voter_id, candidate_id) VALUES (?, ?)");
    $stmt->execute([$voterId, $candidateId]);

    // Update voter status
    $stmt = $pdo->prepare("UPDATE voters SET status_memilih = 1 WHERE id = ?");
    $stmt->execute([$voterId]);

    // Commit transaction
    $pdo->commit();

    // Clear voter session
    session_destroy();

    $response['success'] = true;
    $response['message'] = 'Suara berhasil disimpan!';
    
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Check for duplicate entry (UNIQUE constraint violation)
    if ($e->getCode() == 23000) {
        $response['message'] = 'Anda sudah memberikan suara (double vote dicegah).';
    } else {
        $response['message'] = 'Terjadi kesalahan sistem: ' . $e->getMessage();
    }
}

echo json_encode($response);