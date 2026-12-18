
<?php

session_start();

require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nim = trim($_POST['nim'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nim === '' || $password === '') {

        $message = 'NIM dan password wajib diisi.';

    } else {

        $sql = "SELECT * FROM users WHERE nim = :nim";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['nim' => $nim]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nim'] = $user['nim'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header('Location: ../dashboard.php');
            exit;

        } else {

            $message = 'NIM atau password salah.';

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Kembali.in</title>
</head>
<body>

    <h1>Login Kembali.in</h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">

        <label>NIM</label><br>
        <input type="text" name="nim" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>
