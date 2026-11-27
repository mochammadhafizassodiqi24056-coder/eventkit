
<?php

require_once "config/database.php";
require_once "config/auth.php";

// Jika sudah login, arahkan sesuai role
if (is_logged_in()) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['role'] === 'vendor') {
        header("Location: vendor/dashboard.php");
    } else {
        header("Location: customer/dashboard.php");
    }
    exit;
}

// Ambil pesan dari proses sebelumnya
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, name, email, password, role
         FROM users
         WHERE email = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        // Periksa status Vendor sebelum membuat sesi login
        if ($user['role'] === 'vendor') {

            $vendor_stmt = mysqli_prepare(
                $conn,
                "SELECT status
                 FROM vendors
                 WHERE user_id = ?
                 LIMIT 1"
            );

            mysqli_stmt_bind_param(
                $vendor_stmt,
                "i",
                $user['id']
            );

            mysqli_stmt_execute($vendor_stmt);
            mysqli_stmt_bind_result($vendor_stmt, $vendor_status);

            $vendor_found = mysqli_stmt_fetch($vendor_stmt);

            mysqli_stmt_close($vendor_stmt);

            if (!$vendor_found) {

                $error = "Profil Vendor tidak ditemukan. Silakan hubungi Admin.";

            } elseif ($vendor_status === 'pending') {

                $error = "Pendaftaran Vendor Anda masih menunggu persetujuan Admin.";

            } elseif ($vendor_status !== 'active') {

                $error = "Akun Vendor Anda sedang tidak aktif. Silakan hubungi Admin.";

            }
        }

        // Login hanya dilanjutkan jika tidak ada pesan error
        if ($error === '') {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {

                case 'admin':
                    header("Location: admin/dashboard.php");
                    break;

                case 'vendor':
                    header("Location: vendor/dashboard.php");
                    break;

                case 'customer':
                    header("Location: customer/dashboard.php");
                    break;

                default:
                    session_unset();
                    session_destroy();
                    die("Role akun tidak valid.");
            }

            exit;
        }

    } else {

        $error = "Email atau password salah.";

    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EVENTKIT</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <a href="index.php" class="brand">EVENTKIT</a>

        <h1>Selamat Datang</h1>
        <p class="subtitle">Login untuk melanjutkan ke EVENTKIT.</p>

        <?php if ($error): ?>
            <div class="alert error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>"
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                required
                autocomplete="email"
                value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
            >

            <button type="submit" class="auth-button">
                Login
            </button>

        </form>

        <p class="auth-footer">
            Belum memiliki akun?
            <a href="register.php">Daftar</a>
        </p>

    </div>

</div>

</body>
</html>
