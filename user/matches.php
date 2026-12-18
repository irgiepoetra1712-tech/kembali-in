
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$user_id = $_SESSION['user_id'];

// Ambil hasil matching milik user yang sedang login
$sql = "SELECT
            matches.id AS match_id,
            matches.score,
            matches.status AS match_status,
            lost.id AS lost_id,
            lost.item_name AS lost_name,
            lost.type AS lost_type,
            found.id AS found_id,
            found.item_name AS found_name,
            found.type AS found_type
        FROM matches
        INNER JOIN reports AS lost
            ON matches.lost_report_id = lost.id
        INNER JOIN reports AS found
            ON matches.found_report_id = found.id
        WHERE lost.user_id = :lost_user
           OR found.user_id = :found_user
        ORDER BY matches.score DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'lost_user' => $user_id,
    'found_user' => $user_id
]);

$matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Kecocokan - Kembali.in</title>
</head>
<body>

    <h1>Rekomendasi Kecocokan</h1>

    <a href="../dashboard.php">Kembali ke Dashboard</a>

    <hr>

    <?php if (count($matches) > 0): ?>

        <?php foreach ($matches as $match): ?>

            <div>
                <h2>
                    Skor Kecocokan:
                    <?= htmlspecialchars($match['score']) ?>/100
                </h2>

                <p>
                    Status:
                    <?= htmlspecialchars($match['match_status']) ?>
                </p>

                <p>
                    Laporan Kehilangan:
                    <?= htmlspecialchars($match['lost_name']) ?>
                </p>

                <p>
                    Laporan Penemuan:
                    <?= htmlspecialchars($match['found_name']) ?>
                </p>


                <?php if ($match['found_id'] && $match['found_type'] === 'FOUND'): ?>

                    <a href="claim.php?id=<?= urlencode($match['found_id']) ?>">
                        <button type="button">Ajukan Klaim</button>
                    </a>

                <?php endif; ?>

                <hr>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Belum ada rekomendasi kecocokan untuk laporan kamu.</p>

    <?php endif; ?>

</body>
</html>
