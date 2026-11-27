
<?php

require_once "config/database.php";

// Batasi akses hanya dari komputer lokal
$allowed_hosts = ['127.0.0.1', '::1', 'localhost'];

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', $allowed_hosts, true)) {
    http_response_code(403);
    exit("Akses ditolak.");
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = "Administrator EVENTKIT";
    $email = "admin@eventkit.local";
    $password = $_POST['password'] ?? '';

    if (strlen($password) < 8) {

        $error = "Password harus minimal 8 karakter.";

    } else {

        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, 'admin')
             ON DUPLICATE KEY UPDATE
             name = VALUES(name),
             password = VALUES(password),
             role = 'admin'"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $email,
            $hashed_password
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Akun Admin berhasil dibuat atau diperbarui.";
        } else {
            $error = "Gagal memperbarui akun Admin.";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin EVENTKIT</title>
</head>
<body>

    <h2>Atur Password Admin EVENTKIT</h2>

    <?php if ($message): ?>
        <p style="color: green;">
            <?= htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Password Admin Baru</label>
        <input
            type="password"
            name="password"
            minlength="8"
            required
        >

        <button type="submit">Simpan Password</button>
    </form>

</body>
</html>
