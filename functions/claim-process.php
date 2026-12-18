
<?php
session_start();

// Pastikan mahasiswa sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Pastikan request berasal dari form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/matches.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$report_id = filter_input(
    INPUT_POST,
    'report_id',
    FILTER_VALIDATE_INT
);

$description = trim($_POST['description'] ?? '');

// Validasi input
if (!$report_id || strlen($description) < 10) {
    die("Data klaim tidak valid atau terlalu singkat.");
}

try {

    // Pastikan laporan FOUND aktif dan milik orang lain
    $checkReport = $pdo->prepare(
        "SELECT id FROM reports
         WHERE id = :id
         AND type = 'FOUND'
         AND status = 'active'
         AND user_id != :user_id"
    );

    $checkReport->execute([
        'id' => $report_id,
        'user_id' => $user_id
    ]);

    if (!$checkReport->fetch()) {
        die("Laporan tidak ditemukan atau tidak dapat diklaim.");
    }

    // Periksa apakah mahasiswa sudah pernah mengajukan klaim
    $checkClaim = $pdo->prepare(
        "SELECT id FROM claims
         WHERE report_id = :report_id
         AND claimant_id = :claimant_id
         AND status = 'pending'"
    );

    $checkClaim->execute([
        'report_id' => $report_id,
        'claimant_id' => $user_id
    ]);

    if ($checkClaim->fetch()) {
        die("Kamu sudah memiliki pengajuan klaim yang menunggu pemeriksaan.");
    }

    // Simpan pengajuan klaim
    $insert = $pdo->prepare(
        "INSERT INTO claims
        (report_id, claimant_id, description, status)
        VALUES
        (:report_id, :claimant_id, :description, 'pending')"
    );

    $insert->execute([
        'report_id' => $report_id,
        'claimant_id' => $user_id,
        'description' => $description
    ]);

    header('Location: ../user/matches.php?claim=success');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Terjadi kesalahan saat menyimpan klaim.");
}
