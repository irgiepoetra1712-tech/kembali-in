
<?php

session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Hubungkan ke database
require_once __DIR__ . '/../config/database.php';

// Panggil algoritma Matching Engine
require_once __DIR__ . '/matching-engine.php';

try {

    // Ambil semua laporan kehilangan
    $lostQuery = $pdo->query(
        "SELECT * FROM reports
         WHERE type = 'LOST'
         AND status = 'active'"
    );

    $lostReports = $lostQuery->fetchAll(PDO::FETCH_ASSOC);

    // Ambil semua laporan ditemukan
    $foundQuery = $pdo->query(
        "SELECT * FROM reports
         WHERE type = 'FOUND'
         AND status = 'active'"
    );

    $foundReports = $foundQuery->fetchAll(PDO::FETCH_ASSOC);

    // Siapkan query untuk menyimpan hasil
    $insert = $pdo->prepare(
        "INSERT INTO matches
        (lost_report_id, found_report_id, score, status)
        VALUES (:lost_id, :found_id, :score, 'suggested')
        ON DUPLICATE KEY UPDATE score = VALUES(score)"
    );

    $totalMatches = 0;

    // Bandingkan setiap laporan LOST dengan FOUND
    foreach ($lostReports as $lost) {

        foreach ($foundReports as $found) {

            // Jangan cocokkan laporan milik user yang sama
            if ($lost['user_id'] == $found['user_id']) {
                continue;
            }

            // Hitung skor kecocokan
            $score = calculateMatchScore($lost, $found);

            // Simpan jika skor minimal 50
            if ($score >= 50) {

                $insert->execute([
                    'lost_id' => $lost['id'],
                    'found_id' => $found['id'],
                    'score' => $score
                ]);

                $totalMatches++;
            }
        }
    }

    echo "<h1>Matching Engine Berhasil Dijalankan</h1>";
    echo "<p>Jumlah laporan LOST: " . count($lostReports) . "</p>";
    echo "<p>Jumlah laporan FOUND: " . count($foundReports) . "</p>";
    echo "<p>Jumlah pasangan cocok diproses: " . $totalMatches . "</p>";

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Terjadi kesalahan saat menjalankan Matching Engine.");
}
