<?php

require_once "config/database.php";
require_once "config/auth.php";

if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'customer';

    $business_name = trim($_POST['business_name'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = "Semua data wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";
    } elseif (!in_array($role, ['customer', 'vendor'], true)) {
        $error = "Role tidak valid.";
    } elseif (
        $role === 'vendor' &&
        ($business_name === '' || $city === '')
    ) {
        $error = "Nama bisnis dan kota wajib diisi untuk Vendor.";
    } else {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {

            $error = "Email sudah terdaftar.";
        } else {

            mysqli_begin_transaction($conn);

            try {

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO users (name, email, password, role)
                     VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssss",
                    $name,
                    $email,
                    $hashed_password,
                    $role
                );

                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Gagal membuat akun.");
                }

                $user_id = mysqli_insert_id($conn);

                // Membuat profil bisnis jika mendaftar sebagai vendor
                if ($role === 'vendor') {

                    $vendor_stmt = mysqli_prepare(
                        $conn,
                        "INSERT INTO vendors
                         (user_id, business_name, city, status)
                         VALUES (?, ?, ?, 'pending')"
                    );

                    mysqli_stmt_bind_param(
                        $vendor_stmt,
                        "iss",
                        $user_id,
                        $business_name,
                        $city
                    );

                    if (!mysqli_stmt_execute($vendor_stmt)) {
                        throw new Exception("Gagal membuat profil vendor.");
                    }
                }

                mysqli_commit($conn);

                if ($role === 'vendor') {
                    $success = "Pendaftaran berhasil! Akun Vendor Anda sedang menunggu persetujuan Admin.";
                } else {
                    $success = "Registrasi berhasil. Silakan login.";
                }
            } catch (Exception $e) {

                mysqli_rollback($conn);

                $error = "Registrasi gagal. Silakan coba kembali.";
            }
        }

        mysqli_stmt_close($check);
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - EVENTKIT</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>

    <div class="auth-container">

        <div class="auth-card">

            <a href="index.php" class="brand">EVENTKIT</a>

            <h1>Buat Akun</h1>
            <p class="subtitle">Bergabung dan mulai gunakan EVENTKIT.</p>

            <?php if ($error): ?>
                <div class="alert error">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert success">
                    <?= htmlspecialchars($success); ?>
                    <a href="login.php">Login sekarang</a>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(csrf_token()); ?>">

                <label>Nama Lengkap</label>
                <input type="text" name="name" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Password</label>
                <input type="password" name="password" minlength="8" required>

                <label>Daftar Sebagai</label>
                <select name="role" id="role" required>
                    <option value="customer">Customer</option>
                    <option value="vendor">Vendor</option>
                </select>

                <div id="vendor-fields" style="display: none;">

                    <label>Nama Bisnis</label>
                    <input type="text" name="business_name" id="business_name">

                    <label>Kota</label>
                    <input type="text" name="city" id="city">

                </div>

                <button type="submit" class="auth-button">
                    Daftar Sekarang
                </button>

            </form>

            <p class="auth-footer">
                Sudah memiliki akun?
                <a href="login.php">Login</a>
            </p>

        </div>

    </div>

    <script>
        const roleSelect = document.getElementById("role");
        const vendorFields = document.getElementById("vendor-fields");
        const businessName = document.getElementById("business_name");
        const city = document.getElementById("city");

        function updateVendorFields() {
            const isVendor = roleSelect.value === "vendor";

            vendorFields.style.display = isVendor ? "block" : "none";

            businessName.required = isVendor;
            city.required = isVendor;
        }

        roleSelect.addEventListener("change", updateVendorFields);

        updateVendorFields();
    </script>

</body>

</html>