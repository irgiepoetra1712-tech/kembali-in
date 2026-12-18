
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/my-reports.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$report_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$report_id) {
    die("ID laporan tidak valid.");
}

// Pastikan laporan milik user yang sedang login
$check = $pdo->prepare(
    "SELECT * FROM reports WHERE id = :id AND user_id = :user_id"
);

$check->execute([
    'id' => $report_id,
    'user_id' => $user_id
]);

$report = $check->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    die("Laporan tidak ditemukan.");
}

// Ambil data dari form
$type = $_POST['type'] ?? '';
$item_name = trim($_POST['item_name'] ?? '');
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$color = trim($_POST['color'] ?? '');
$location_id = filter_input(INPUT_POST, 'location_id', FILTER_VALIDATE_INT);
$event_date = $_POST['event_date'] ?? '';
$description = trim($_POST['description'] ?? '');

if (
    !in_array($type, ['LOST', 'FOUND'], true) ||
    $item_name === '' ||
    !$category_id ||
    !$location_id ||
    $event_date === '' ||
    $description === ''
) {
    die("Data laporan belum lengkap atau tidak valid.");
}

// Validasi tanggal
$date = DateTime::createFromFormat('!Y-m-d', $event_date);

if (!$date || $date->format('Y-m-d') !== $event_date) {
    die("Format tanggal tidak valid.");
}

// Validasi kategori
$categoryCheck = $pdo->prepare(
    "SELECT COUNT(*) FROM categories WHERE id = ?"
);
$categoryCheck->execute([$category_id]);

if (!$categoryCheck->fetchColumn()) {
    die("Kategori tidak valid.");
}

// Validasi lokasi
$locationCheck = $pdo->prepare(
    "SELECT COUNT(*) FROM locations WHERE id = ?"
);
$locationCheck->execute([$location_id]);

if (!$locationCheck->fetchColumn()) {
    die("Lokasi tidak valid.");
}

// Pertahankan foto lama jika tidak ada foto baru
$photo_path = $report['photo_path'];
$new_photo_path = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        die("Upload foto gagal.");
    }

    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    $tmp_name = $_FILES['photo']['tmp_name'];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp_name);

    $allowed_types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed_types[$mime])) {
        die("Format foto harus JPG, PNG, atau WEBP.");
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed_types[$mime];

    $upload_dir = __DIR__ . '/../uploads/';
    $destination = $upload_dir . $filename;

    if (!move_uploaded_file($tmp_name, $destination)) {
        die("Foto gagal disimpan.");
    }

    $new_photo_path = 'uploads/' . $filename;
    $photo_path = $new_photo_path;
}

// Update database
try {
    $sql = "UPDATE reports SET
                type = :type,
                item_name = :item_name,
                category_id = :category_id,
                color = :color,
                location_id = :location_id,
                event_date = :event_date,
                description = :description,
                photo_path = :photo_path
            WHERE id = :id AND user_id = :user_id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'type' => $type,
        'item_name' => $item_name,
        'category_id' => $category_id,
        'color' => $color !== '' ? $color : null,
        'location_id' => $location_id,
        'event_date' => $event_date,
        'description' => $description,
        'photo_path' => $photo_path,
        'id' => $report_id,
        'user_id' => $user_id
    ]);

    // Hapus foto lama setelah update berhasil
    if ($new_photo_path !== null && !empty($report['photo_path'])) {
        $old_photo = __DIR__ . '/../' . $report['photo_path'];

        if (is_file($old_photo)) {
            unlink($old_photo);
        }
    }

    header('Location: ../user/my-reports.php?updated=1');
    exit;

} catch (PDOException $e) {

    // Hapus foto baru jika update database gagal
    if ($new_photo_path !== null) {
        $new_photo = __DIR__ . '/../' . $new_photo_path;

        if (is_file($new_photo)) {
            unlink($new_photo);
        }
    }

    error_log($e->getMessage());
    die("Gagal memperbarui laporan.");
}
