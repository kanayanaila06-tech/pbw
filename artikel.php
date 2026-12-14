<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
require_once 'koneksi.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function redirectWithMessage($message) {
    header('Location: artikel.php?pesan=' . urlencode($message));
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
$error = '';
$edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, $_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan muat ulang halaman.');
    }

    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if ($judul === '' || $isi === '') {
        $error = 'Judul dan isi artikel wajib diisi.';
    } else {
        $gambar = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Gambar gagal diunggah.';
            } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
                $error = 'Ukuran gambar maksimal 2 MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['gambar']['tmp_name']);
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($allowed[$mime])) {
                    $error = 'Format gambar harus JPG, PNG, atau WEBP.';
                } else {
                    $folder = __DIR__ . '/uploads';
                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }
                    $namaFile = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
                    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $folder . '/' . $namaFile)) {
                        $gambar = $namaFile;
                    } else {
                        $error = 'Gambar tidak dapat disimpan.';
                    }
                }
            }
        }

        if ($error === '') {
            if ($id > 0) {
                if ($gambar !== '') {
                    $stmt = $conn->prepare('UPDATE article SET judul=?, isi=?, gambar=?, tanggal=NOW(), username=? WHERE id=?');
                    $stmt->bind_param('ssssi', $judul, $isi, $gambar, $_SESSION['username'], $id);
                } else {
                    $stmt = $conn->prepare('UPDATE article SET judul=?, isi=?, tanggal=NOW(), username=? WHERE id=?');
                    $stmt->bind_param('sssi', $judul, $isi, $_SESSION['username'], $id);
                }
                if ($stmt->execute()) {
                    $stmt->close();
                    redirectWithMessage('Artikel berhasil diperbarui.');
                }
                $error = 'Artikel gagal diperbarui: ' . $conn->error;
                $stmt->close();
            } else {
                $stmt = $conn->prepare('INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, NOW(), ?)');
                $stmt->bind_param('ssss', $judul, $isi, $gambar, $_SESSION['username']);
                if ($stmt->execute()) {
                    $stmt->close();
                    redirectWithMessage('Artikel berhasil ditambahkan.');
                }
                $error = 'Artikel gagal ditambahkan: ' . $conn->error;
                $stmt->close();
            }
        }
    }
}

if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    $token = $_GET['token'] ?? '';
    if ($idHapus > 0 && hash_equals($csrfToken, $token)) {
        $stmt = $conn->prepare('DELETE FROM article WHERE id=?');
        $stmt->bind_param('i', $idHapus);
        $stmt->execute();
        $stmt->close();
        redirectWithMessage('Artikel berhasil dihapus.');
    }
    $error = 'Permintaan hapus tidak valid.';
}

if (isset($_GET['edit'])) {
    $idEdit = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM article WHERE id=?');
    $stmt->bind_param('i', $idEdit);
    $stmt->execute();
    $resultEdit = $stmt->get_result();
    $edit = $resultEdit->fetch_assoc();
    $stmt->close();
    if (!$edit) $error = 'Artikel yang dipilih tidak ditemukan.';
}

$result = $conn->query('SELECT * FROM article ORDER BY id DESC');
if (!$result) {
    die('Gagal mengambil data artikel. Pastikan database_crud.sql sudah diimpor.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Artikel - My Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">naya</a>
        <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
            <a class="nav-link" href="index.php"><i class="bi bi-house me-1"></i>Beranda</a>
            <span class="nav-user">Hai, <?= e($_SESSION['username']); ?></span>
            <a class="nav-link logout-link" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </div>
    </div>
</nav>
<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div><span class="eyebrow">MY DAILY JOURNAL</span><h1 class="judul mb-1">CRUD Data Article</h1><p class="text-secondary mb-0">Kelola artikel melalui fitur tambah, baca, edit, dan hapus.</p></div>
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
    </div>

    <?php if (isset($_GET['pesan'])): ?><div class="alert alert-success alert-dismissible fade show"><?= e($_GET['pesan']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error); ?></div><?php endif; ?>

    <div class="card shadow-sm p-4 mb-4">
        <h2 class="h4 mb-3"><?= $edit ? 'Edit Artikel' : 'Tambah Artikel'; ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
            <input type="hidden" name="id" value="<?= e($edit['id'] ?? ''); ?>">
            <div class="mb-3"><label for="judul" class="form-label">Judul</label><input class="form-control" id="judul" name="judul" type="text" maxlength="255" value="<?= e($edit['judul'] ?? ''); ?>" required></div>
            <div class="mb-3"><label for="isi" class="form-label">Isi Artikel</label><textarea class="form-control" id="isi" name="isi" rows="5" required><?= e($edit['isi'] ?? ''); ?></textarea></div>
            <div class="mb-3"><label for="gambar" class="form-label">Gambar (opsional, JPG/PNG/WEBP maks. 2 MB)</label><input class="form-control" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp"><?php if (!empty($edit['gambar'])): ?><small class="text-secondary">Gambar saat ini: <?= e($edit['gambar']); ?>. Kosongkan jika tidak ingin mengganti.</small><?php endif; ?></div>
            <button class="btn btn-danger" type="submit" name="<?= $edit ? 'update' : 'simpan'; ?>"><i class="bi bi-save me-1"></i><?= $edit ? 'Update Artikel' : 'Simpan Artikel'; ?></button>
            <?php if ($edit): ?><a href="artikel.php" class="btn btn-outline-secondary ms-1">Batal</a><?php endif; ?>
        </form>
    </div>

    <div class="card shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h4 mb-0">Daftar Artikel</h2><span class="badge text-bg-secondary"><?= $result->num_rows; ?> artikel</span></div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead><tr><th>No</th><th>Judul</th><th>Isi</th><th>Gambar</th><th>Tanggal</th><th>Username</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if ($result->num_rows > 0): $no = 1; while ($data = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++; ?></td><td><?= e($data['judul']); ?></td>
                        <td><?= nl2br(e(mb_strimwidth((string)$data['isi'], 0, 100, '...'))); ?></td>
                        <td><?php if (!empty($data['gambar']) && is_file(__DIR__ . '/uploads/' . basename($data['gambar']))): ?><img src="uploads/<?= rawurlencode(basename($data['gambar'])); ?>" alt="Gambar artikel" style="width:65px;height:50px;object-fit:cover;border-radius:8px"><?php else: ?><span class="text-secondary">-</span><?php endif; ?></td>
                        <td><?= e($data['tanggal']); ?></td><td><?= e($data['username']); ?></td>
                        <td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="artikel.php?edit=<?= (int)$data['id']; ?>"><i class="bi bi-pencil"></i> Edit</a> <a class="btn btn-sm btn-outline-danger" href="artikel.php?hapus=<?= (int)$data['id']; ?>&token=<?= e($csrfToken); ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?')"><i class="bi bi-trash"></i> Hapus</a></td>
                    </tr>
                <?php endwhile; else: ?><tr><td colspan="7" class="text-center text-secondary py-4">Belum ada artikel. Silakan tambahkan artikel melalui form di atas.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<footer class="text-white text-center p-3">&copy; <?= date('Y'); ?> Kanaya Naila - My Daily Journal</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
