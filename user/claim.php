<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Ambil ID laporan FOUND dari URL
$report_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
// Hanya menampilka formulir,tidak menyimpan data,data disimpan diclaim-process
if (!$report_id) {
    die("ID laporan tidak valid.");
}

// Pastikan laporan FOUND tersedia dan aktif
$stmt = $pdo->prepare(
    "SELECT id, item_name, description
     FROM reports
     WHERE id = :id
     AND type = 'FOUND'
     AND status = 'active'
     AND user_id != :user_id"
);

$stmt->execute([
    'id' => $report_id,
    'user_id' => $_SESSION['user_id']
]);

$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    die("Laporan tidak ditemukan atau tidak dapat diklaim.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Klaim - Kembali.in</title>
</head>
<body>

    <h1>Ajukan Klaim Barang</h1>

    <h3><?= htmlspecialchars($report['item_name']) ?></h3>

    <p><?= htmlspecialchars($report['description']) ?></p>

    <form action="../functions/claim-process.php" method="POST">

        <input
            type="hidden"
            name="report_id"
            value="<?= htmlspecialchars($report['id']) ?>"
        >

        <label>Jelaskan bukti kepemilikan barang:</label>
        <br>

        <textarea
            name="description"
            rows="5"
            required
            minlength="10"
            placeholder="Jelaskan ciri khusus barang yang tidak tercantum dalam laporan..."
        ></textarea>

        <br><br>

        <button type="submit">Ajukan Klaim</button>

    </form>

    <br>

    <a href="matches.php">Kembali ke Rekomendasi</a>

</body>
</html>
