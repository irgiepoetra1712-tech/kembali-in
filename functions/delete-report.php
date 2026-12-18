
<?php
session_start();

// 1. Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// 2. Hapus hanya melalui metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/my-reports.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$report_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$report_id) {
    die("ID laporan tidak valid.");
}

// 3. Cari laporan milik user
$stmt = $pdo->prepare(
    "SELECT photo_path FROM reports
     WHERE id = :id AND user_id = :user_id"
);

$stmt->execute([
    'id' => $report_id,
    'user_id' => $user_id
]);

$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    die("Laporan tidak ditemukan atau bukan milik kamu.");
}

// 4. Hapus data laporan dari database
try {
    $delete = $pdo->prepare(
        "DELETE FROM reports
         WHERE id = :id AND user_id = :user_id"
    );

    $delete->execute([
        'id' => $report_id,
        'user_id' => $user_id
    ]);

    // 5. Hapus foto setelah data berhasil dihapus
    if (!empty($report['photo_path'])) {
        $photo = __DIR__ . '/../' . $report['photo_path'];

        if (is_file($photo)) {
            unlink($photo);
        }
    }

    header('Location: ../user/my-reports.php?deleted=1');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Gagal menghapus laporan.");
}
