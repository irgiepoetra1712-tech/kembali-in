
<?php

function calculateMatchScore($lost, $found)
{
    $score = 0;

    // 1. Kategori: maksimal 30 poin
    if ($lost['category_id'] == $found['category_id']) {
        $score += 30;
    }

    // 2. Warna: maksimal 20 poin
    $lostColor = strtolower(trim($lost['color'] ?? ''));
    $foundColor = strtolower(trim($found['color'] ?? ''));

    if ($lostColor !== '' && $lostColor === $foundColor) {
        $score += 20;
    }

    // 3. Lokasi: maksimal 20 poin
    if (
        !empty($lost['location_id']) &&
        $lost['location_id'] == $found['location_id']
    ) {
        $score += 20;
    }

    // 4. Tanggal: maksimal 20 poin
    $lostDate = new DateTime($lost['event_date']);
    $foundDate = new DateTime($found['event_date']);

    $dateDifference = (int) $lostDate
        ->diff($foundDate)
        ->days;

    if ($dateDifference <= 1) {
        $score += 20;
    } elseif ($dateDifference <= 3) {
        $score += 15;
    } elseif ($dateDifference <= 7) {
        $score += 10;
    } elseif ($dateDifference <= 14) {
        $score += 5;
    }

    // 5. Deskripsi: maksimal 10 poin
    $lostWords = preg_split(
        '/\s+/',
        strtolower(trim($lost['description'] ?? ''))
    );

    $foundWords = preg_split(
        '/\s+/',
        strtolower(trim($found['description'] ?? ''))
    );

    $lostWords = array_unique(
        array_filter($lostWords, fn($word) => strlen($word) > 2)
    );

    $foundWords = array_unique(
        array_filter($foundWords, fn($word) => strlen($word) > 2)
    );

    $commonWords = array_intersect($lostWords, $foundWords);

    $totalWords = count(
        array_unique(array_merge($lostWords, $foundWords))
    );

    if ($totalWords > 0) {
        $similarity = count($commonWords) / $totalWords;
        $score += round($similarity * 10);
    }

    return $score;
}
