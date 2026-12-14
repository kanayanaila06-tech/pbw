<?php
session_start();

if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

require_once 'koneksi.php';

$error = '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    if ($usernameInput === '' || $passwordInput === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $password = md5($passwordInput);

        $stmt = $conn->prepare(
            "SELECT id, username FROM user WHERE username = ? AND password = ?"
        );

        if ($stmt) {
            $stmt->bind_param("ss", $usernameInput, $password);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row) {
                session_regenerate_id(true);
                $_SESSION['username'] = $row['username'];

                header('Location: index.php');
                exit;
            }

            $error = 'Username atau password salah. Silakan coba lagi.';
            $stmt->close();
        } else {
            $error = 'Terjadi kesalahan saat memproses login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - My Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-logo"><i class="bi bi-person-circle"></i></div>
        <h1>My Daily Journal</h1>
        <p class="login-subtitle">Silakan masuk untuk melanjutkan</p>
        <hr>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username"
                    placeholder="Masukkan username"
                    value="<?= htmlspecialchars($usernameInput, ENT_QUOTES, 'UTF-8'); ?>"
                    required autofocus autocomplete="username">
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    placeholder="Masukkan password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-danger w-100 login-button">Login</button>
        </form>
    </main>
</body>
</html>
