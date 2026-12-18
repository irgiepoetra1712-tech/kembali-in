
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Mengambil semua kategori
$categoryQuery = $pdo->query(
    "SELECT id, name FROM categories ORDER BY name ASC"
);

$categories = $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

// Mengambil semua lokasi
$locationQuery = $pdo->query(
    "SELECT id, name FROM locations ORDER BY name ASC"
);

$locations = $locationQuery->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - Kembali.in</title>
</head>
<body>

    <h1>Buat Laporan Barang</h1>

    <form action="../functions/report-process.php"
          method="POST"
          enctype="multipart/form-data">

        <label>Jenis Laporan</label><br>
        <select name="type" required>
            <option value="">Pilih jenis laporan</option>
            <option value="LOST">Barang Hilang</option>
            <option value="FOUND">Barang Ditemukan</option>
        </select>

        <br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="item_name" required>

        <br><br>

        <label>Kategori</label><br>
        <select name="category_id" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Warna Barang</label><br>
        <input type="text" name="color">

        <br><br>

        <label>Lokasi Kejadian</label><br>
        <select name="location_id" required>
            <option value="">Pilih lokasi</option>
            <?php foreach ($locations as $location): ?>
                <option value="<?= $location['id'] ?>">
                    <?= htmlspecialchars($location['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>

        <label>Tanggal Kejadian</label><br>
        <input type="date" name="event_date" required>

        <br><br>

        <label>Deskripsi Barang</label><br>
        <textarea name="description" required></textarea>

        <br><br>

        <label>Foto Barang</label><br>
        <input type="file" name="photo"
               accept="image/jpeg,image/png,image/webp">

        <br><br>

        <button type="submit">Kirim Laporan</button>

    </form>

</body>
</html>
