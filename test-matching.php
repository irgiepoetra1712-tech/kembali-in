
<?php

// Memanggil algoritma Matching Engine
require_once __DIR__ . '/functions/matching-engine.php';

// Simulasi laporan barang hilang
$lost = [
    'category_id' => 2,
    'color' => 'Hitam',
    'location_id' => 5,
    'event_date' => '2026-12-17',
    'description' => 'Dompet kulit hitam berisi kartu mahasiswa'
];

// Simulasi laporan barang ditemukan

$found = [
    'category_id' => 2,
    'color' => 'Cokelat',
    'location_id' => 5,
    'event_date' => '2026-12-18',
    'description' => 'Dompet kulit ditemukan dekat parkiran'
];


// Jalankan perhitungan
$score = calculateMatchScore($lost, $found);

// Tampilkan hasil
echo "<h1>Matching Engine Test</h1>";
echo "<p>Skor kecocokan: " . $score . "/100</p>";

?>
