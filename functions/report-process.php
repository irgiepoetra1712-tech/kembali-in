
<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/create-report.php');
    exit;
}

// 1. Ambil data form
$type = $_POST['type'] ?? '';
$item_name = trim($_POST['item_name'] ?? '');
$category_id = (int) ($_POST['category_id'] ?? 0);
$location_id = (int) ($_POST['location_id'] ?? 0);
$color = trim($_POST['color'] ?? '');
$event_date = $_POST['event_date'] ?? '';
$description = trim($_POST['description'] ?? '');

// 2. Validasi data wajib
$allowed_types = ['LOST', 'FOUND'];

if (
    !in_array($type, $allowed_types, true) ||
    $item_name === '' ||
    $category_id <= 0 ||
    $location_id <= 0 ||
    $event_date === '' ||
    $description === ''
) {
    die('Data laporan tidak lengkap atau tidak valid.');
}

// 3. Validasi kategori dan lokasi
$check = $pdo->prepare(
    "SELECT
        (SELECT COUNT(*) FROM categories WHERE id = :category_id) AS category_exists,
        (SELECT COUNT(*) FROM locations WHERE id = :location_id) AS location_exists"
);

$check->execute([
    'category_id' => $category_id,
    'location_id' => $location_id
]);

$reference = $check->fetch(PDO::FETCH_ASSOC);

if (!$reference['category_exists'] || !$reference['location_exists']) {
    die('Kategori atau lokasi tidak ditemukan.');
}

// 4. Validasi tanggal
$date = DateTime::createFromFormat('!Y-m-d', $event_date);

if (!$date || $date->format('Y-m-d') !== $event_date) {
    die('Format tanggal tidak valid.');
}

// 5. Validasi foto
$photo_path = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        die('Upload foto gagal.');
    }

    if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        die('Ukuran foto maksimal 2 MB.');
    }

    $allowed_mimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['photo']['tmp_name']);

    if (!isset($allowed_mimes[$mime])) {
        die('Format foto harus JPG, PNG, atau WEBP.');
    }

    $upload_dir = __DIR__ . '/../uploads/';

    if (!is_dir($upload_dir)) {
        die('Folder uploads tidak ditemukan.');
    }

    $filename = bin2hex(random_bytes(16))
        . '.' . $allowed_mimes[$mime];

    if (!move_uploaded_file(
        $_FILES['photo']['tmp_name'],
        $upload_dir . $filename
    )) {
        die('Foto gagal disimpan.');
    }

    $photo_path = 'uploads/' . $filename;
}

// 6. Simpan laporan ke database
try {

    $sql = "INSERT INTO reports (
        user_id,
        category_id,
        location_id,
        type,
        item_name,
        description,
        color,
        event_date,
        photo_path
    ) VALUES (
        :user_id,
        :category_id,
        :location_id,
        :type,
        :item_name,
        :description,
        :color,
        :event_date,
        :photo_path
    )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'category_id' => $category_id,
        'location_id' => $location_id,
        'type' => $type,
        'item_name' => $item_name,
        'description' => $description,
        'color' => $color !== '' ? $color : null,
        'event_date' => $event_date,
        'photo_path' => $photo_path
    ]);

    header('Location: ../user/my-reports.php?success=1');
    exit;

} catch (PDOException $e) {

    if ($photo_path !== null && file_exists(__DIR__ . '/../' . $photo_path)) {
        unlink(__DIR__ . '/../' . $photo_path);
    }

    error_log($e->getMessage());
    die('Laporan gagal disimpan. Silakan coba lagi.');

}
