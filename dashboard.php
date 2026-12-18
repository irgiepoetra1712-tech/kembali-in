
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kembali.in</title>
</head>
<body>

    <h1>Selamat datang di Kembali.in!</h1>

    <p>
        Halo,
        <?= htmlspecialchars($_SESSION['full_name']) ?>
    </p>

    <p>NIM: <?= htmlspecialchars($_SESSION['nim']) ?></p>

    <p>Role: <?= htmlspecialchars($_SESSION['role']) ?></p>

    <a href="auth/logout.php">Logout</a>

</body>
</html>
