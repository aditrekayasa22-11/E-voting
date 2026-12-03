<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['voter_id'])) {
    header('Location: ../login_pemilih.php');
    exit;
}

$voterId = $_SESSION['voter_id'];
$voterNama = $_SESSION['voter_nama'];
$voterKelas = $_SESSION['voter_kelas'];

// Check election status
$stmt = $pdo->query("SELECT status_pemilihan FROM settings WHERE id = 1");
$setting = $stmt->fetch();
$statusPemilihan = $setting['status_pemilihan'];

// Check if voter already voted
$stmt = $pdo->prepare("SELECT status_memilih FROM voters WHERE id = ?");
$stmt->execute([$voterId]);
$voter = $stmt->fetch();

if (!$voter || $voter['status_memilih'] == 1) {
    session_destroy();
    header('Location: ../login_pemilih.php?error=already_voted');
    exit;
}

if ($statusPemilihan === 'ditutup') {
    header('Location: ../login_pemilih.php?error=closed');
    exit;
}

// Tampilkan pop-up sambutan hanya sekali setelah login
$showWelcome = !empty($_SESSION['voter_welcome']);
unset($_SESSION['voter_welcome']);
$voterInitial = strtoupper(substr($voterNama, 0, 1));

// Get candidates
$stmt = $pdo->query("SELECT * FROM candidates ORDER BY nomor_urut ASC");
$candidates = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara - E-Voting</title>
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body style="background: #f4f6f9; min-height: 100vh;">
    <nav class="navbar" style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="voter-logo-wrap">
                    <img src="../assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" class="voter-logo">
                </div>
                <div>
                    <div class="fw-bold"><?= htmlspecialchars($voterNama) ?></div>
                    <small class="text-muted"><?= htmlspecialchars($voterKelas) ?></small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <div class="badge badge-warning"><i class="bi bi-check2-square me-1"></i>BILIK SUARA</div>
                    <div class="text-muted small mt-1">Pilih 1 kandidat</div>
                </div>
                <a href="../logout.php" class="voter-logout" title="Keluar dari bilik suara"
                   onclick="return confirm('Yakin ingin keluar dari bilik suara? Suara Anda belum dikirim.');">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 100px; padding-bottom: 2rem;">
        <div class="text-center mb-4">
            <p class="voter-school">SMK PGRI 2 Ponorogo</p>
            <h3 class="mb-1">Pemilihan Ketua Organisasi</h3>
            <p class="text-muted">Pilih salah satu kandidat di bawah ini</p>
        </div>

        <?php if (empty($candidates)): ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-people fs-1 text-muted"></i>
                    <h4 class="mt-3">Belum Ada Kandidat</h4>
                    <p class="text-muted">Silakan hubungi panitia pemilihan.</p>
                </div>
            </div>
        <?php else: ?>
            <form id="votingForm" action="simpan_suara.php" method="POST">
                <input type="hidden" name="candidate_id" id="selectedCandidateId">
                
                <div class="row g-3" id="candidatesContainer">
                    <?php foreach ($candidates as $c): ?>
                    <div class="col-md-4">
                        <div class="candidate-card h-100" data-candidate-id="<?= $c['id'] ?>" onclick="selectCandidate(this, <?= $c['id'] ?>)">
                            <?php if ($c['foto']): ?>
                                <img src="../uploads/kandidat/<?= $c['foto'] ?>" alt="<?= htmlspecialchars($c['nama']) ?>" class="candidate-img">
                            <?php else: ?>
                                <div class="candidate-img-placeholder">
                                    <i class="bi bi-person"></i>
                                </div>
                            <?php endif; ?>
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge badge-primary fs-6"><?= $c['nomor_urut'] ?></span>
                                </div>
                                <h5 class="mb-1"><?= htmlspecialchars($c['nama']) ?></h5>
                                <p class="text-muted small mb-2"><?= htmlspecialchars($c['kelas']) ?></p>
                                <?php if ($c['visi']): ?>
                                    <div class="text-muted small mb-2">
                                        <strong>Visi:</strong> <?= htmlspecialchars($c['visi']) ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($c['misi']): ?>
                                    <div class="text-muted small">
                                        <strong>Misi:</strong> <?= htmlspecialchars($c['misi']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-transparent border-0 pt-0">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="candidate_radio" value="<?= $c['id'] ?>" id="radio_<?= $c['id'] ?>" onchange="selectCandidate(document.querySelector('[data-candidate-id=\"' + <?= $c['id'] ?> + '\"]'), <?= $c['id'] ?>)">
                                    <label class="form-check-label w-100 text-center fw-bold" for="radio_<?= $c['id'] ?>">
                                        <i class="bi bi-circle me-1"></i> Pilih Kandidat Ini
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-4" id="submitSection" style="display: none;">
                    <button type="button" class="btn btn-success btn-lg px-5" data-bs-toggle="modal" data-bs-target="#confirmModal">
                        <i class="bi bi-check-circle me-2"></i>Konfirmasi & Kirim Suara
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($showWelcome): ?>
    <!-- Welcome Modal -->
    <div class="modal fade welcome-modal" id="welcomeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="welcomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="welcome-hero">
                    <div class="welcome-icon"><img src="../assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" class="welcome-logo"></div>
                    <h3 id="welcomeModalLabel">Halo, <?= htmlspecialchars($voterNama) ?>! 👋</h3>
                    <p>Selamat datang di bilik suara digital E-Voting.</p>
                </div>
                <div class="welcome-body">
                    <div class="welcome-identity">
                        <div class="welcome-avatar"><?= htmlspecialchars($voterInitial) ?></div>
                        <div class="welcome-identity-text">
                            <strong><?= htmlspecialchars($voterNama) ?></strong>
                            <span><?= htmlspecialchars($voterKelas) ?></span>
                        </div>
                        <span class="welcome-verified"><i class="bi bi-shield-check"></i> Terverifikasi</span>
                    </div>

                    <p class="welcome-text">Sebelum memberikan suara, luangkan waktu untuk membaca <strong>visi dan misi</strong> setiap kandidat. Suara yang sudah dikirim <strong>tidak dapat diubah</strong>.</p>

                    <div class="welcome-steps">
                        <div class="welcome-step">
                            <span class="step-num">1</span>
                            <div>
                                <strong>Pilih kandidat</strong>
                                <small>Klik kartu kandidat pilihan Anda.</small>
                            </div>
                        </div>
                        <div class="welcome-step">
                            <span class="step-num">2</span>
                            <div>
                                <strong>Periksa pilihan</strong>
                                <small>Pastikan kandidat yang dipilih sudah benar.</small>
                            </div>
                        </div>
                        <div class="welcome-step">
                            <span class="step-num">3</span>
                            <div>
                                <strong>Konfirmasi suara</strong>
                                <small>Klik &ldquo;Ya, Kirim Suara&rdquo; untuk menyelesaikan.</small>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn welcome-start-btn w-100" data-bs-dismiss="modal">
                        <i class="bi bi-check2-circle me-1"></i> Saya Siap, Mulai Memilih
                    </button>
                    <p class="welcome-footnote"><i class="bi bi-lock-fill me-1"></i> Pilihan Anda bersifat rahasia dan aman.</p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-question-circle me-2"></i>Konfirmasi Pilihan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="mb-3">Apakah Anda yakin memilih kandidat ini?</p>
                    <div id="confirmCandidateInfo" class="p-3 bg-light rounded"></div>
                    <p class="text-danger fw-bold mt-3 mb-0"><i class="bi bi-exclamation-triangle me-1"></i> Suara tidak dapat diubah setelah dikirim!</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" id="btnConfirmVote">
                        <i class="bi bi-check-lg me-1"></i> Ya, Kirim Suara
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-5">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-check-lg fs-1"></i>
                    </div>
                    <h4>Terima Kasih!</h4>
                    <p class="text-muted mb-3">Suara Anda telah tercatat.</p>
                    <p class="small text-muted">Anda akan keluar otomatis dalam <span id="countdown">5</span> detik...</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedCandidate = null;

        function selectCandidate(card, candidateId) {
            // Update UI
            document.querySelectorAll('.candidate-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            
            // Update radio
            document.getElementById('radio_' + candidateId).checked = true;
            
            // Store selection
            selectedCandidate = candidateId;
            document.getElementById('selectedCandidateId').value = candidateId;
            
            // Show submit button
            document.getElementById('submitSection').style.display = 'block';
        }

        // Confirm vote
        document.getElementById('btnConfirmVote').addEventListener('click', function() {
            if (!selectedCandidate) return;
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
            modal.hide();
            
            // Submit form via fetch
            const formData = new FormData();
            formData.append('candidate_id', selectedCandidate);
            
            fetch('simpan_suara.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success modal
                    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                    successModal.show();
                    
                    // Countdown and redirect
                    let count = 5;
                    const countdownEl = document.getElementById('countdown');
                    const interval = setInterval(() => {
                        count--;
                        countdownEl.textContent = count;
                        if (count <= 0) {
                            clearInterval(interval);
                            window.location.href = '../logout.php';
                        }
                    }, 1000);
                    
                    // Also redirect on modal hidden
                    document.getElementById('successModal').addEventListener('hidden.bs.modal', () => {
                        window.location.href = '../logout.php';
                    });
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan suara'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim suara');
            });
        });

        // Populate confirm modal
        document.getElementById('confirmModal').addEventListener('show.bs.modal', function() {
            if (!selectedCandidate) return;
            
            const card = document.querySelector('[data-candidate-id="' + selectedCandidate + '"]');
            const nama = card.querySelector('h5').textContent;
            const kelas = card.querySelector('p').textContent;
            const foto = card.querySelector('img, .candidate-img-placeholder').outerHTML;
            
            document.getElementById('confirmCandidateInfo').innerHTML = `
                <div class="d-flex align-items-center justify-content-center gap-3">
                    ${foto.replace('class="candidate-img"', 'style="width: 60px; height: 60px; object-fit: cover; border-radius: 0.375rem;"').replace('class="candidate-img-placeholder"', 'style="width: 60px; height: 60px; border-radius: 0.375rem;"')}
                    <div class="text-start">
                        <strong>${nama}</strong><br>
                        <small class="text-muted">${kelas}</small>
                    </div>
                </div>
            `;
        });

        <?php if ($showWelcome): ?>
        // Tampilkan pop-up sambutan satu kali setelah pemilih berhasil login
        new bootstrap.Modal(document.getElementById('welcomeModal')).show();
        <?php endif; ?>
    </script>
</body>
</html>