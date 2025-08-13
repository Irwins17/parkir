<?php
session_start();

// Jika sudah login
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: petugas/index.php");
    }
    exit;
}

// 🔑 Koneksi database
$configPaths = [
    __DIR__ . "/config.php",
    __DIR__ . "/config/config.php",
    dirname(__DIR__) . "/config.php",
    dirname(__DIR__) . "/config/config.php"
];

$found = false;
foreach ($configPaths as $path) {
    if (file_exists($path)) {
        include $path;
        $found = true;
        break;
    }
}
if (!$found) die("File config.php tidak ditemukan.");

// ✅ Proses register
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = "petugas";

    // cek username
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $hashedPassword, $role);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
        } else {
            $error = "Terjadi kesalahan saat registrasi.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Petugas - Parkir</title>
    <?php require_once('template/css.php'); ?>
</head>
<body class="bg-light">

<div class="container d-flex flex-column min-vh-100 justify-content-center align-items-center">
    <div class="login-card shadow-lg rounded-4" style="width: 100%; max-width: 400px;">
        <div class="card-header bg-success text-white p-4">
            <div class="d-flex align-items-center">
                <div class="bg-white rounded-circle p-2 me-3">
                    <i class="bi bi-person-plus-fill text-success fs-4"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-semibold">Register Petugas</h4>
                    <small class="opacity-75">Buat akun petugas</small>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4 bg-white">
            <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Username</label>
                    <input type="text" class="form-control" name="username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Daftar</button>
            </form>
        </div>
        
        <div class="card-footer bg-light p-3 text-center">
            <a href="login.php" class="btn btn-link small text-primary">Sudah punya akun? Login</a>
        </div>
    </div>
</div>

<?php require_once('template/js.php'); ?>
</body>
</html>
