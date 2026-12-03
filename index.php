<?php
session_start();
require_once 'koneksi.php';

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function candidatePhoto(array $candidate): string
{
    $foto = trim((string)($candidate['foto'] ?? ''));
    if ($foto !== '' && is_file(__DIR__ . '/uploads/kandidat/' . $foto)) {
        return 'uploads/kandidat/' . rawurlencode($foto);
    }
    return 'assets/img/logo.png';
}

function excerpt(?string $text, int $limit = 135): string
{
    $text = trim(preg_replace('/\s+/', ' ', (string)$text));
    if ($text === '') {
        return 'Visi dan misi kandidat belum diisi.';
    }
    return mb_strimwidth($text, 0, $limit, '…');
}

$candidates = $pdo->query("SELECT * FROM candidates ORDER BY nomor_urut ASC")->fetchAll();
$totalVoters = (int)$pdo->query("SELECT COUNT(*) FROM voters")->fetchColumn();
$totalCandidates = count($candidates);
$status = $pdo->query("SELECT status_pemilihan FROM settings LIMIT 1")->fetchColumn() ?: 'dibuka';
$isOpen = $status === 'dibuka';
$heroCandidates = array_slice($candidates, 0, 3);
$selectedHero = count($heroCandidates) > 1 ? 1 : 0;
$year = date('Y');
$candidateCol = $totalCandidates === 3 ? 'col-sm-6 col-lg-4' : 'col-sm-6 col-lg-3';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Landing page E-Voting Pemilihan Ketua Organisasi SMK PGRI 2 Ponorogo. Kenali kandidat, pahami visi misi, dan gunakan hak suara Anda.">
    <title>E-Voting Ketua Organisasi - SMK PGRI 2 Ponorogo</title>
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/landing.css" rel="stylesheet">
</head>
<body class="landing-page">

<header class="site-header" id="siteHeader">
    <div class="container">
        <nav class="landing-nav">
            <a class="brand" href="index.php" aria-label="Beranda E-Voting SMK PGRI 2 Ponorogo">
                <span class="brand-mark"><img src="assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo"></span>
                <span class="brand-copy">
                    <strong>E-Voting</strong>
                    <small>SMK PGRI 2 Ponorogo</small>
                </span>
            </a>

            <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="navMenu">
                <span></span><span></span><span></span>
            </button>

            <div class="nav-menu" id="navMenu">
                <a href="#beranda" class="active">Beranda</a>
                <a href="#kandidat">Kandidat</a>
                <a href="#alur">Tata Cara</a>
                <a href="#informasi">Informasi</a>
                <div class="nav-actions">
                    <a href="login_admin.php" class="btn-nav-ghost"><i class="bi bi-shield-lock"></i> Admin</a>
                    <a href="login_pemilih.php" class="btn-nav-primary">Masuk Pemilih <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </nav>
    </div>
</header>

<main>
    <section class="hero" id="beranda">
        <div class="hero-glow hero-glow-a"></div>
        <div class="hero-glow hero-glow-b"></div>
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-copy">
                        <span class="eyebrow"><i class="bi bi-patch-check-fill"></i> Pemilihan Ketua Organisasi <?= $year ?></span>
                        <h1>Suara Anda, <span>Masa Depan</span> Organisasi.</h1>
                        <p class="hero-lead">Gunakan hak suara Anda untuk memilih ketua organisasi yang akan membawa perubahan. Kenali setiap kandidat, pahami visi misinya, lalu tentukan pilihan dengan bijak.</p>
                        <div class="hero-actions">
                            <?php if ($isOpen): ?>
                                <a href="login_pemilih.php" class="btn-hero-primary">Mulai Memilih <i class="bi bi-arrow-right"></i></a>
                            <?php else: ?>
                                <a href="#informasi" class="btn-hero-primary">Pemilihan Ditutup <i class="bi bi-info-circle"></i></a>
                            <?php endif; ?>
                            <a href="#kandidat" class="btn-hero-secondary"><i class="bi bi-people"></i> Lihat Kandidat</a>
                        </div>
                        <div class="hero-trust">
                            <span><i class="bi bi-check-circle-fill"></i> 1 pemilih, 1 suara</span>
                            <span><i class="bi bi-lock-fill"></i> Suara rahasia</span>
                            <span><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ballot-visual">
                        <div class="float-card float-card-a">
                            <i class="bi bi-people-fill"></i>
                            <div><strong><?= $totalVoters ?></strong><small>Pemilih terdaftar</small></div>
                        </div>
                        <div class="float-card float-card-b">
                            <i class="bi bi-patch-check-fill"></i>
                            <div><strong>100%</strong><small>Suara terverifikasi</small></div>
                        </div>

                        <div class="ballot-card">
                            <div class="ballot-top">
                                <span class="ballot-label"><i class="bi bi-ui-checks"></i> Surat Suara Digital</span>
                                <span class="status-pill <?= $isOpen ? 'open' : 'closed' ?>"><span class="dot"></span> <?= $isOpen ? 'Dibuka' : 'Ditutup' ?></span>
                            </div>
                            <div class="ballot-title">Pilih Ketua Organisasi</div>
                            <div class="ballot-sub">SMK PGRI 2 Ponorogo</div>

                            <?php if (!empty($heroCandidates)): ?>
                                <div class="ballot-options">
                                    <?php foreach ($heroCandidates as $index => $c): ?>
                                        <div class="ballot-option <?= $index === $selectedHero ? 'selected' : '' ?>">
                                            <span class="option-photo"><img src="<?= h(candidatePhoto($c)) ?>" alt="<?= h($c['nama']) ?>" loading="eager"></span>
                                            <span class="option-info">
                                                <strong><?= h($c['nama']) ?></strong>
                                                <small>Kandidat <?= h(str_pad($c['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?> &bull; <?= h($c['kelas']) ?></small>
                                            </span>
                                            <span class="option-radio"><i class="bi bi-check-lg"></i></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="ballot-empty">Kandidat belum tersedia.</div>
                            <?php endif; ?>

                            <div class="ballot-footer">
                                <span><i class="bi bi-shield-lock-fill"></i> Pilihan Anda bersifat rahasia</span>
                                <span class="ballot-step">01 / 03</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-icon blue"><i class="bi bi-people-fill"></i></span>
                    <div><strong><?= $totalVoters ?></strong><span>Pemilih terdaftar</span></div>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-icon indigo"><i class="bi bi-person-video3"></i></span>
                    <div><strong><?= $totalCandidates ?></strong><span>Kandidat resmi</span></div>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-icon amber"><i class="bi bi-1-circle-fill"></i></span>
                    <div><strong>1</strong><span>Suara per pemilih</span></div>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-icon <?= $isOpen ? 'green' : 'red' ?>"><i class="bi <?= $isOpen ? 'bi-broadcast' : 'bi-pause-circle-fill' ?>"></i></span>
                    <div><strong><?= $isOpen ? 'Dibuka' : 'Ditutup' ?></strong><span>Status pemilihan</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section candidates-section" id="kandidat">
        <div class="container">
            <div class="section-head">
                <span class="section-tag">Profil Kandidat</span>
                <h2>Kenali Calon Ketua Organisasi</h2>
                <p>Pelajari latar belakang, visi, dan misi setiap kandidat sebelum menentukan pilihan Anda.</p>
            </div>

            <?php if (!empty($candidates)): ?>
                <div class="row g-4">
                    <?php foreach ($candidates as $c): ?>
                        <div class="<?= $candidateCol ?>">
                            <article class="candidate-card">
                                <div class="candidate-photo">
                                    <img src="<?= h(candidatePhoto($c)) ?>" alt="Foto kandidat <?= h($c['nama']) ?>" loading="lazy">
                                    <span class="candidate-number"><?= h(str_pad($c['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?></span>
                                    <span class="candidate-status">Kandidat</span>
                                </div>
                                <div class="candidate-body">
                                    <h3><?= h($c['nama']) ?></h3>
                                    <p class="candidate-class"><i class="bi bi-mortarboard-fill"></i> <?= h($c['kelas']) ?></p>
                                    <p class="candidate-vision"><?= h(excerpt($c['visi'])) ?></p>
                                    <button type="button" class="candidate-link" data-bs-toggle="modal" data-bs-target="#candidateModal<?= (int)$c['id'] ?>">
                                        Lihat Visi &amp; Misi <i class="bi bi-arrow-up-right"></i>
                                    </button>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-person-x"></i>
                    <h3>Belum ada kandidat</h3>
                    <p>Data kandidat akan ditampilkan setelah ditambahkan oleh panitia.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section flow-section" id="alur">
        <div class="container">
            <div class="section-head light">
                <span class="section-tag">Tata Cara Memilih</span>
                <h2>Empat Langkah, Satu Pilihan Terbaik</h2>
                <p>Proses memilih dirancang sederhana, aman, dan cepat agar setiap pemilih dapat menggunakan hak suaranya dengan nyaman.</p>
            </div>
            <div class="flow-grid">
                <div class="flow-card">
                    <span class="flow-step">01</span>
                    <span class="flow-icon"><i class="bi bi-key-fill"></i></span>
                    <h3>Masuk dengan Token</h3>
                    <p>Gunakan token unik atau kartu RFID yang telah diberikan oleh panitia pemilihan.</p>
                </div>
                <div class="flow-card">
                    <span class="flow-step">02</span>
                    <span class="flow-icon"><i class="bi bi-journal-text"></i></span>
                    <h3>Pelajari Kandidat</h3>
                    <p>Baca visi dan misi setiap kandidat agar pilihan Anda berdasarkan pertimbangan yang matang.</p>
                </div>
                <div class="flow-card">
                    <span class="flow-step">03</span>
                    <span class="flow-icon"><i class="bi bi-check2-square"></i></span>
                    <h3>Pilih Satu Kandidat</h3>
                    <p>Tentukan satu kandidat yang menurut Anda paling tepat untuk memimpin organisasi.</p>
                </div>
                <div class="flow-card">
                    <span class="flow-step">04</span>
                    <span class="flow-icon"><i class="bi bi-send-check-fill"></i></span>
                    <h3>Konfirmasi Suara</h3>
                    <p>Periksa kembali pilihan Anda, lalu kirim suara. Setelah dikirim, suara tidak dapat diubah.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section info-section" id="informasi">
        <div class="container">
            <div class="info-panel">
                <div class="info-content">
                    <span class="section-tag">Informasi Pemilihan</span>
                    <h2>Pemilihan yang Aman, Rahasia, dan Terpercaya</h2>
                    <p class="info-lead">E-Voting SMK PGRI 2 Ponorogo dirancang untuk memastikan setiap suara tercatat dengan benar, tanpa mengorbankan kerahasiaan pilihan pemilih.</p>

                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-icon"><i class="bi bi-person-check-fill"></i></span>
                            <div>
                                <h3>Satu Pemilih, Satu Suara</h3>
                                <p>Sistem memvalidasi status pemilih sehingga setiap orang hanya dapat memberikan satu suara.</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <span class="info-icon"><i class="bi bi-shield-lock-fill"></i></span>
                            <div>
                                <h3>Akses Token &amp; RFID</h3>
                                <p>Masuk ke bilik suara menggunakan token unik atau kartu RFID yang terdaftar oleh panitia.</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <span class="info-icon"><i class="bi bi-incognito"></i></span>
                            <div>
                                <h3>Kerahasiaan Terjaga</h3>
                                <p>Pilihan Anda tidak ditampilkan kepada siapa pun. Hanya rekap suara yang dihitung oleh sistem.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="status-card">
                    <div class="status-card-head">
                        <div>
                            <span class="status-card-label">Status Pemilihan</span>
                            <h3>Ketua Organisasi <?= $year ?></h3>
                        </div>
                        <span class="status-badge <?= $isOpen ? 'open' : 'closed' ?>"><span></span><?= $isOpen ? 'Dibuka' : 'Ditutup' ?></span>
                    </div>
                    <p class="status-description"><?= $isOpen ? 'Pemilihan sedang berlangsung. Gunakan hak suara Anda sebelum periode pemilihan berakhir.' : 'Periode pemilihan telah ditutup. Terima kasih atas partisipasi seluruh pemilih.' ?></p>
                    <div class="status-meta">
                        <div class="status-meta-item"><strong><?= $totalVoters ?></strong><span>Pemilih terdaftar</span></div>
                        <div class="status-meta-item"><strong><?= $totalCandidates ?></strong><span>Kandidat resmi</span></div>
                    </div>
                    <?php if ($isOpen): ?>
                        <a href="login_pemilih.php" class="status-cta">Masuk ke Bilik Suara <i class="bi bi-arrow-right"></i></a>
                    <?php else: ?>
                        <span class="status-cta disabled">Pemilihan Ditutup <i class="bi bi-lock"></i></span>
                    <?php endif; ?>
                    <p class="status-note"><i class="bi bi-info-circle"></i> Gunakan token atau kartu RFID yang diberikan panitia.</p>
                </aside>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <span class="cta-eyebrow"><i class="bi bi-megaphone-fill"></i> Suara Anda menentukan arah organisasi</span>
                    <h2>Siap menggunakan hak suara Anda?</h2>
                    <p>Masuk ke bilik suara digital, pilih kandidat terbaik, dan menjadi bagian dari perubahan.</p>
                </div>
                <div class="cta-actions">
                    <?php if ($isOpen): ?>
                        <a href="login_pemilih.php" class="btn-cta-white">Masuk Sekarang <i class="bi bi-arrow-right"></i></a>
                    <?php else: ?>
                        <a href="#informasi" class="btn-cta-white">Lihat Informasi <i class="bi bi-info-circle"></i></a>
                    <?php endif; ?>
                    <a href="#kandidat" class="btn-cta-ghost">Kenali Kandidat</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <a class="brand" href="index.php">
                    <span class="brand-mark"><img src="assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo"></span>
                    <span class="brand-copy">
                        <strong>E-Voting</strong>
                        <small>SMK PGRI 2 Ponorogo</small>
                    </span>
                </a>
                <p>Sistem pemilihan ketua organisasi berbasis digital yang aman, rahasia, dan mudah digunakan.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <a href="#beranda">Beranda</a>
                <a href="#kandidat">Kandidat</a>
                <a href="#alur">Tata Cara</a>
                <a href="#informasi">Informasi</a>
            </div>
            <div class="footer-col">
                <h4>Akses</h4>
                <a href="login_pemilih.php">Login Pemilih</a>
                <a href="login_admin.php">Login Admin</a>
                <a href="login_pemilih.php">Bilik Suara</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= $year ?> SMK PGRI 2 Ponorogo. Panitia Pemilihan Ketua Organisasi.</span>
            <span>E-Voting &bull; v1.0</span>
        </div>
    </div>
</footer>

<?php foreach ($candidates as $c): ?>
    <div class="modal fade candidate-modal" id="candidateModal<?= (int)$c['id'] ?>" tabindex="-1" aria-labelledby="candidateModalLabel<?= (int)$c['id'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="candidate-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
                <div class="row g-0">
                    <div class="col-md-5 candidate-modal-photo">
                        <img src="<?= h(candidatePhoto($c)) ?>" alt="Foto kandidat <?= h($c['nama']) ?>">
                    </div>
                    <div class="col-md-7">
                        <div class="candidate-modal-body">
                            <span class="candidate-modal-number">Kandidat <?= h(str_pad($c['nomor_urut'], 2, '0', STR_PAD_LEFT)) ?></span>
                            <h3 id="candidateModalLabel<?= (int)$c['id'] ?>"><?= h($c['nama']) ?></h3>
                            <p class="candidate-modal-class"><i class="bi bi-mortarboard-fill"></i> <?= h($c['kelas']) ?></p>

                            <div class="vision-block">
                                <h4><i class="bi bi-bullseye"></i> Visi</h4>
                                <p><?= nl2br(h($c['visi'] ?: 'Belum ada data visi.')) ?></p>
                            </div>
                            <div class="vision-block">
                                <h4><i class="bi bi-list-check"></i> Misi</h4>
                                <p><?= nl2br(h($c['misi'] ?: 'Belum ada data misi.')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const siteHeader = document.getElementById('siteHeader');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            navToggle.classList.toggle('active', isOpen);
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            navToggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
        });

        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('open');
                navToggle.classList.remove('active');
                navToggle.setAttribute('aria-expanded', 'false');
                navToggle.setAttribute('aria-label', 'Buka menu');
            });
        });
    }

    const onScroll = () => {
        if (siteHeader) {
            siteHeader.classList.toggle('scrolled', window.scrollY > 12);
        }
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    const navLinks = [...document.querySelectorAll('.nav-menu > a[href^="#"]')];
    const sections = navLinks.map((link) => document.querySelector(link.getAttribute('href'))).filter(Boolean);

    if ('IntersectionObserver' in window && sections.length) {
        const spy = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                navLinks.forEach((link) => {
                    link.classList.toggle('active', link.getAttribute('href') === '#' + entry.target.id);
                });
            });
        }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 });

        sections.forEach((section) => spy.observe(section));
    }

    const candidateId = new URLSearchParams(window.location.search).get('kandidat');
    if (candidateId) {
        const modalElement = document.getElementById('candidateModal' + candidateId.replace(/\D/g, ''));
        if (modalElement) {
            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        }
    }
</script>
</body>
</html>
