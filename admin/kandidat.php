<?php
$pageTitle = 'Kelola Kandidat';
require_once 'init.php';

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $nomor_urut = (int)($_POST['nomor_urut'] ?? 0);
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $visi = trim($_POST['visi'] ?? '');
            $misi = trim($_POST['misi'] ?? '');
            $foto = null;
            
            if ($nomor_urut && $nama && $kelas) {
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    $fileType = mime_content_type($_FILES['foto']['tmp_name']);
                    
                    if (in_array($fileType, $allowedTypes)) {
                        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                        $foto = 'kandidat_' . time() . '.' . $ext;
                        move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/kandidat/' . $foto);
                    } else {
                        $message = 'Format foto tidak didukung! Gunakan JPG, PNG, atau GIF.';
                        $messageType = 'danger';
                    }
                }
                
                if (!$message) {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO candidates (nomor_urut, nama, kelas, foto, visi, misi) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->execute([$nomor_urut, $nama, $kelas, $foto, $visi, $misi]);
                        $message = 'Kandidat berhasil ditambahkan!';
                        $messageType = 'success';
                    } catch (PDOException $e) {
                        if ($e->getCode() == 23000) {
                            $message = 'Nomor urut sudah digunakan!';
                        } else {
                            $message = 'Gagal menambahkan kandidat: ' . $e->getMessage();
                        }
                        $messageType = 'danger';
                    }
                }
            } else {
                $message = 'Nomor urut, nama, dan kelas wajib diisi!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $nomor_urut = (int)($_POST['nomor_urut'] ?? 0);
            $nama = trim($_POST['nama'] ?? '');
            $kelas = trim($_POST['kelas'] ?? '');
            $visi = trim($_POST['visi'] ?? '');
            $misi = trim($_POST['misi'] ?? '');
            
            if ($id && $nomor_urut && $nama && $kelas) {
                $foto = $_POST['current_foto'] ?? null;
                
                if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    $fileType = mime_content_type($_FILES['foto']['tmp_name']);
                    
                    if (in_array($fileType, $allowedTypes)) {
                        if ($foto && file_exists('../uploads/kandidat/' . $foto)) {
                            unlink('../uploads/kandidat/' . $foto);
                        }
                        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                        $foto = 'kandidat_' . time() . '.' . $ext;
                        move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/kandidat/' . $foto);
                    } else {
                        $message = 'Format foto tidak didukung!';
                        $messageType = 'danger';
                    }
                }
                
                if (!$message) {
                    try {
                        $stmt = $pdo->prepare("UPDATE candidates SET nomor_urut = ?, nama = ?, kelas = ?, foto = ?, visi = ?, misi = ? WHERE id = ?");
                        $stmt->execute([$nomor_urut, $nama, $kelas, $foto, $visi, $misi, $id]);
                        $message = 'Kandidat berhasil diperbarui!';
                        $messageType = 'success';
                    } catch (PDOException $e) {
                        if ($e->getCode() == 23000) {
                            $message = 'Nomor urut sudah digunakan!';
                        } else {
                            $message = 'Gagal memperbarui kandidat: ' . $e->getMessage();
                        }
                        $messageType = 'danger';
                    }
                }
            } else {
                $message = 'Semua field wajib diisi!';
                $messageType = 'danger';
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id) {
                $stmt = $pdo->prepare("SELECT foto FROM candidates WHERE id = ?");
                $stmt->execute([$id]);
                $candidate = $stmt->fetch();
                
                if ($candidate && $candidate['foto'] && file_exists('../uploads/kandidat/' . $candidate['foto'])) {
                    unlink('../uploads/kandidat/' . $candidate['foto']);
                }
                
                $stmt = $pdo->prepare("DELETE FROM candidates WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Kandidat berhasil dihapus!';
                $messageType = 'success';
            }
        }
    }
    
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $messageType;
        header('Location: kandidat.php');
        exit;
    }
}

$stmt = $pdo->query("SELECT * FROM candidates ORDER BY nomor_urut ASC");
$candidates = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col-lg-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Kelola Kandidat</h2>
            <p class="text-muted">Tambah, edit, atau hapus data kandidat</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAdd">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kandidat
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
                        <th style="width: 80px;">No Urut</th>
                        <th style="width: 100px;">Foto</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Visi</th>
                        <th>Misi</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidates as $c): ?>
                    <tr>
                        <td><strong><?= $c['nomor_urut'] ?></strong></td>
                        <td>
                            <?php if ($c['foto']): ?>
                                <img src="../uploads/kandidat/<?= $c['foto'] ?>" alt="<?= htmlspecialchars($c['nama']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 0.375rem;">
                            <?php else: ?>
                                <div class="candidate-img-placeholder" style="width: 60px; height: 60px; font-size: 1.5rem; border-radius: 0.375rem;">
                                    <i class="bi bi-person"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($c['nama']) ?></td>
                        <td><?= htmlspecialchars($c['kelas']) ?></td>
                        <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($c['visi'] ?? '-') ?></td>
                        <td class="text-truncate" style="max-width: 200px;"><?= htmlspecialchars($c['misi'] ?? '-') ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1" onclick="editCandidate(<?= htmlspecialchars(json_encode($c)) ?>)">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteCandidate(<?= $c['id'] ?>, '<?= htmlspecialchars($c['nama']) ?>')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($candidates)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data kandidat</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add -->
<div class="modal fade" id="modalAdd" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kandidat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nomor Urut <span class="text-danger">*</span></label>
                                <input type="number" name="nomor_urut" class="form-control" required min="1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="kelas" class="form-control" required placeholder="Contoh: XII IPA 1">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required placeholder="Nama kandidat">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF. Max 2MB. Rasio 1:1 direkomendasikan.</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Visi</label>
                        <textarea name="visi" class="form-control" rows="3" placeholder="Visi kandidat"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Misi</label>
                        <textarea name="misi" class="form-control" rows="4" placeholder="Misi kandidat (pisahkan dengan baris baru)"></textarea>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data" id="formEdit">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="current_foto" id="edit_current_foto">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kandidat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nomor Urut <span class="text-danger">*</span></label>
                                <input type="number" name="nomor_urut" id="edit_nomor_urut" class="form-control" required min="1">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="kelas" id="edit_kelas" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foto Saat Ini</label>
                        <div id="edit_foto_preview"></div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ganti Foto (opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Visi</label>
                        <textarea name="visi" id="edit_visi" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Misi</label>
                        <textarea name="misi" id="edit_misi" class="form-control" rows="4"></textarea>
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
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Kandidat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus kandidat <strong id="delete_nama"></strong>?</p>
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

<script>
function editCandidate(c) {
    document.getElementById('edit_id').value = c.id;
    document.getElementById('edit_nomor_urut').value = c.nomor_urut;
    document.getElementById('edit_nama').value = c.nama;
    document.getElementById('edit_kelas').value = c.kelas;
    document.getElementById('edit_visi').value = c.visi || '';
    document.getElementById('edit_misi').value = c.misi || '';
    document.getElementById('edit_current_foto').value = c.foto || '';
    
    const preview = document.getElementById('edit_foto_preview');
    if (c.foto) {
        preview.innerHTML = `<img src="../uploads/kandidat/${c.foto}" alt="" style="width: 100px; height: 100px; object-fit: cover; border-radius: 0.375rem;">`;
    } else {
        preview.innerHTML = '<span class="text-muted">Tidak ada foto</span>';
    }
    
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

function deleteCandidate(id, nama) {
    document.getElementById('delete_id').value = id;
    document.getElementById('delete_nama').textContent = nama;
    new bootstrap.Modal(document.getElementById('modalDelete')).show();
}
</script>

<?php require_once 'footer.php'; ?>