<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Daily Journal - Kanaya Naila</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#beranda">naya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link" href="#beranda">Beranda</a>
                <a class="nav-link" href="#profil">Profil</a>
                <a class="nav-link" href="#hobi">Hobi</a>
                <a class="nav-link" href="#jadwal">Jadwal</a>
                <a class="nav-link" href="#catatan">Catatan</a>
                <a class="nav-link" href="artikel.php">CRUD Artikel</a>
                <a class="nav-link" href="#kontak">Kontak</a>
                
                <span class="nav-user d-none d-lg-inline">Hai, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span>
                <a class="nav-link logout-link" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                <div class="d-flex gap-2 ms-lg-3 my-2 my-lg-0">
                    <button id="tombolDark" class="btn btn-dark btn-sm" type="button">
                        <i class="bi bi-moon-stars-fill"></i> Dark
                    </button>
                    <button id="tombolLight" class="btn btn-danger btn-sm" type="button">
                        <i class="bi bi-sun-fill"></i> Light
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>

<header id="beranda" class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <span class="eyebrow">PERSONAL JOURNAL</span>
                <h1 class="judul">Hello, Welcome!</h1>
                <p>Selamat datang di website pribadi saya.</p>
                <a href="#profil" class="btn btn-success">Lihat Profil</a>
                <a href="artikel.php" class="btn btn-outline-dark ms-1">Kelola Artikel</a>
                <div class="mt-3"><span id="tanggalJam" aria-live="polite"></span></div>
            </div>
            <div class="col-md-5 text-center mt-3">
                <img src="assets/Screenshot 2026-10-26 201347.png"
     alt="Foto Profil Kanaya"
     class="foto rounded-3 border border-3 border-white">
                <h5 class="mt-3 mb-1">Kanaya Naila</h5>
                <p>Mahasiswi Teknik Informatika</p>
            </div>
        </div>
    </div>
</header>

<section id="profil">
    <div class="container">
        <h2 class="judul">My Profile</h2>
        <p>Informasi singkat tentang diri saya.</p>
        <div class="card shadow-sm p-3">
            <table class="table table-striped mb-0">
                <tr><th>Nama</th><td>Kanaya Naila</td></tr>
                <tr><th>NIM</th><td>A11.2025.16578</td></tr>
                <tr><th>Program Studi</th><td>Teknik Informatika</td></tr>
                <tr><th>Universitas</th><td>Universitas Dian Nuswantoro</td></tr>
                <tr><th>Hobi</th><td>Bermain Musik</td></tr>
                <tr><th>Minat</th><td>Cybersecurity</td></tr>
            </table>
        </div>
    </div>
</section>

<section id="hobi" class="bg-white">
    <div class="container">
        <h2 class="judul">My Hobbies</h2>
        <div class="card shadow-sm p-3">
            <h5>Bermain Musik</h5>
            <p class="mb-0">Saya suka bermain musik dan mendengarkan lagu saat waktu luang atau mengerjakan tugas. Musik membuat saya lebih santai. Saya juga senang mempelajari hal baru, terutama tentang teknologi.</p>
        </div>
    </div>
</section>

<section id="jadwal">
    <div class="container">
        <h2 class="judul">My Class Schedule</h2>
        <p>Jadwal perkuliahan setiap hari.</p>
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="card shadow-sm jadwal-card"><h5 class="hari text-center p-2">Senin</h5><div class="card-body"><div class="table-responsive"><table class="table table-bordered text-center"><tr><th>Waktu</th><th>Mata Kuliah</th><th>Ruang</th></tr><tr><td>07.00-09.30</td><td>Logika Informatika</td><td>H.3.8</td></tr><tr><td>09.30-12.00</td><td>Probabilitas dan Statistik</td><td>H.4.1</td></tr><tr><td>16.20-18.00</td><td>Basis Data</td><td>H.4.9</td></tr></table></div></div></div></div>
            <div class="col-md-4"><div class="card shadow-sm jadwal-card"><h5 class="hari text-center p-2">Selasa</h5><div class="card-body"><div class="table-responsive"><table class="table table-bordered text-center"><tr><th>Waktu</th><th>Mata Kuliah</th><th>Ruang</th></tr><tr><td>14.10-15.50</td><td>Pemrograman Berbasis Web</td><td>H.7.1</td></tr></table></div></div></div></div>
            <div class="col-md-4"><div class="card shadow-sm jadwal-card"><h5 class="hari text-center p-2">Rabu</h5><div class="card-body"><div class="table-responsive"><table class="table table-bordered text-center"><tr><th>Waktu</th><th>Mata Kuliah</th><th>Ruang</th></tr><tr><td>09.30-12.00</td><td>Rekayasa Perangkat Lunak</td><td>H.5.10</td></tr><tr><td>12.30-15.00</td><td>Kriptografi</td><td>Kulino</td></tr></table></div></div></div></div>
        </div>
        <div class="row g-3 justify-content-center">
            <div class="col-md-4"><div class="card shadow-sm jadwal-card"><h5 class="hari text-center p-2">Kamis</h5><div class="card-body"><div class="table-responsive"><table class="table table-bordered text-center"><tr><th>Waktu</th><th>Mata Kuliah</th><th>Ruang</th></tr><tr><td>08.40-10.20</td><td>Basis Data</td><td>H.7.1</td></tr><tr><td>12.30-15.00</td><td>Sistem Operasi</td><td>H.3.1</td></tr></table></div></div></div></div>
            <div class="col-md-4"><div class="card shadow-sm jadwal-card"><h5 class="hari text-center p-2">Jumat</h5><div class="card-body"><div class="table-responsive"><table class="table table-bordered text-center"><tr><th>Waktu</th><th>Mata Kuliah</th><th>Ruang</th></tr><tr><td>09.30-12.00</td><td>Penambangan Data</td><td>H.5.8</td></tr></table></div></div></div></div>
        </div>
        <div class="alert reminder text-center mt-3"><b>Daily Reminder</b><p class="mb-0">Tetap semangat dan atur waktu dengan baik!</p></div>
    </div>
</section>

<section id="catatan" class="bg-white">
    <div class="container">
        <h2 class="judul">My Learning Notes</h2>
        <div class="row g-3">
            <div class="col-md-4"><div class="card shadow-sm p-3 h-100"><h5>HTML</h5><p class="mb-0">Membuat struktur halaman website.</p></div></div>
            <div class="col-md-4"><div class="card shadow-sm p-3 h-100"><h5>CSS</h5><p class="mb-0">Mengatur warna dan tampilan website.</p></div></div>
            <div class="col-md-4"><div class="card shadow-sm p-3 h-100"><h5>Bootstrap</h5><p class="mb-0">Membantu membuat tampilan responsif.</p></div></div>
        </div>
    </div>
</section>

<section id="kontak">
    <div class="container text-center">
        <h2 class="judul">Contact Me</h2>
        <p>Terima kasih sudah mengunjungi website saya.</p>
        <a href="mailto:kanayanaila06@gmail.com" class="btn btn-success">Kirim Email</a>
    </div>
</section>

<footer class="text-white text-center p-3">&copy; <?= date('Y'); ?> Kanaya Naila</footer>
<button id="scrollTop" type="button" title="Kembali ke atas" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
