
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];

// Ambil ID laporan dari URL
$report_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$report_id) {
    die("ID laporan tidak valid.");
}

// Ambil laporan milik user yang sedang login
$sql = "SELECT * FROM reports
        WHERE id = :id AND user_id = :user_id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'id' => $report_id,
    'user_id' => $user_id
]);

$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    die("Laporan tidak ditemukan atau bukan milik kamu.");
}

// Ambil kategori
$categories = $pdo->query(
    "SELECT id, name FROM categories ORDER BY name ASC"
)->fetchAll(PDO::FETCH_ASSOC);

// Ambil lokasi
$locations = $pdo->query(
    "SELECT id, name FROM locations ORDER BY name ASC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan - Kembali.in</title>
</head>
<body>

    <h1>Edit Laporan</h1>

    <form action="../functions/update-report.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= htmlspecialchars($report['id']) ?>">

        <label>Tipe Laporan</label><br>
        <select name="type" required>
            <option value="LOST" <?= $report['type'] === 'LOST' ? 'selected' : '' ?>>LOST</option>
            <option value="FOUND" <?= $report['type'] === 'FOUND' ? 'selected' : '' ?>>FOUND</option>
        </select><br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="item_name" value="<?= htmlspecialchars($report['item_name']) ?>" required><br><br>

        <label>Kategori</label><br>
        <select name="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= $report['category_id'] == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Warna</label><br>
        <input type="text" name="color" value="<?= htmlspecialchars($report['color'] ?? '') ?>"><br><br>

        <label>Lokasi</label><br>
        <select name="location_id" required>
            <?php foreach ($locations as $location): ?>
                <option value="<?= $location['id'] ?>"
                    <?= $report['location_id'] == $location['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($location['name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Tanggal</label><br>
        <input type="date" name="event_date" value="<?= htmlspecialchars($report['event_date']) ?>" required><br><br>

        <label>Deskripsi</label><br>
        <textarea name="description" required><?= htmlspecialchars($report['description']) ?></textarea><br><br>

        <p>Foto saat ini:</p>

        <?php if (!empty($report['photo_path'])): ?>
            <img src="../<?= htmlspecialchars($report['photo_path']) ?>" width="150" alt="Foto barang">
        <?php else: ?>
            <p>Belum ada foto.</p>
        <?php endif; ?>

        <br><br>

        <label>Ganti Foto (opsional)</label><br>
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><br><br>

        <button type="submit">Simpan Perubahan</button>

    </form>

    <br>
    <a href="my-reports.php">Kembali ke Laporan Saya</a>

</body>
</html>
