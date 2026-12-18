
<?php
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Hubungkan ke database
require_once __DIR__ . '/../config/database.php';

// Ambil ID user yang sedang login
$user_id = $_SESSION['user_id'];

// Ambil laporan milik user
$sql = "SELECT
            reports.*,
            categories.name AS category_name,
            locations.name AS location_name
        FROM reports
        INNER JOIN categories
            ON reports.category_id = categories.id
        LEFT JOIN locations
            ON reports.location_id = locations.id
        WHERE reports.user_id = :user_id
        ORDER BY reports.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['user_id' => $user_id]);

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - Kembali.in</title>
</head>
<body>

    <h1>Laporan Saya</h1>

    <a href="../dashboard.php">Kembali ke Dashboard</a>
    <a href="create-report.php">Buat Laporan Baru</a>

    <hr>

    <?php if (count($reports) > 0): ?>

        <?php foreach ($reports as $report): ?>

            <div>
                <h2>
                    <?= htmlspecialchars($report['item_name']) ?>
                </h2>

                <p>
                    Tipe:
                    <?= htmlspecialchars($report['type']) ?>
                </p>

                <p>
                    Kategori:
                    <?= htmlspecialchars($report['category_name']) ?>
                </p>

                <p>
                    Lokasi:
                    <?= htmlspecialchars($report['location_name'] ?? 'Tidak diketahui') ?>
                </p>

                <p>
                    Warna:
                    <?= htmlspecialchars($report['color'] ?? '-') ?>
                </p>

                <p>
                    Tanggal:
                    <?= htmlspecialchars($report['event_date']) ?>
                </p>

                <p>
                    Deskripsi:
                    <?= htmlspecialchars($report['description']) ?>
                </p>

                <p>
                    Status:
                    <?= htmlspecialchars($report['status']) ?>
                </p>

                <?php if (!empty($report['photo_path'])): ?>
                    <img
                        src="../<?= htmlspecialchars($report['photo_path']) ?>"
                        alt="Foto barang"
                        width="200"
                    >
                <?php endif; ?>


                    <form action="../functions/delete-report.php" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">

                        <input type="hidden" name="id"
                               value="<?= htmlspecialchars($report['id']) ?>">

                        <button type="submit">Hapus Laporan</button>

                    </form>

                <hr>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada laporan yang kamu buat.</p>

    <?php endif; ?>

</body>
</html>
