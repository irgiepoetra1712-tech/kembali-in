
<?php

require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nim = trim($_POST['nim'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nim === '' || $full_name === '' || $password === '') {
        $message = 'Semua kolom wajib diisi.';
    } elseif (strlen($password) < 8) {
        $message = 'Password minimal 8 karakter.';
    } else {

        $check = $pdo->prepare(
            "SELECT id FROM users WHERE nim = :nim"
        );

        $check->execute(['nim' => $nim]);

        if ($check->fetch()) {
            $message = 'NIM sudah terdaftar.';
        } else {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
                    (nim, full_name, password_hash, role)
                    VALUES (:nim, :full_name, :password_hash, 'student')";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'nim' => $nim,
                'full_name' => $full_name,
                'password_hash' => $password_hash
            ]);

            $message = 'Registrasi berhasil!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Kembali.in</title>
</head>
<body>

    <h1>Daftar Kembali.in</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>NIM</label><br>
        <input type="text" name="nim" required>
        <br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="full_name" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Daftar</button>

    </form>

</body>
</html>
