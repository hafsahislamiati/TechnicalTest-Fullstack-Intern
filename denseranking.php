<?php
// Fungsi utama untuk menghitung ranking dense
function denseRanking($ranked, $playerScores) {
    $uniqueRanks = [];
    // Membuat array skor unik dari ranked (skor sudah descending)
    foreach ($ranked as $score) {
        if (!in_array($score, $uniqueRanks)) {
            $uniqueRanks[] = $score;
        }
    }

    $result = [];
    // Untuk setiap skor pemain, cari rankingnya menggunakan binary search rekursif
    foreach ($playerScores as $score) {
        $pos = findRank($uniqueRanks, $score, 0, count($uniqueRanks) - 1);
        $result[] = $pos + 1; // Ranking dimulai dari 1
    }
    return $result;
}

// Fungsi binary search rekursif untuk menemukan posisi ranking
function findRank($arr, $score, $low, $high) {
    if ($low > $high) return $low; // Posisi insert jika tidak ditemukan

    $mid = intdiv($low + $high, 2);

    if ($arr[$mid] == $score) return $mid; // Ditemukan skor sama
    elseif ($arr[$mid] > $score) return findRank($arr, $score, $mid + 1, $high); // Cari di kanan
    else return findRank($arr, $score, $low, $mid - 1); // Cari di kiri
}

// Contoh pemanggilan fungsi dengan 3 input berbeda dan menampilkan output
$ranked1 = [100, 100, 50, 40, 40, 20, 10];
$player1 = [5, 25, 50, 120];
echo "Input Ranked: " . implode(' ', $ranked1) . "\n";
echo "Input Player: " . implode(' ', $player1) . "\n";
echo "Output Ranking: " . implode(' ', denseRanking($ranked1, $player1)) . "\n\n";

$ranked2 = [200, 150, 150, 100, 90];
$player2 = [90, 100, 200];
echo "Input Ranked: " . implode(' ', $ranked2) . "\n";
echo "Input Player: " . implode(' ', $player2) . "\n";
echo "Output Ranking: " . implode(' ', denseRanking($ranked2, $player2)) . "\n\n";

$ranked3 = [300, 200, 200, 100];
$player3 = [50, 200, 350];
echo "Input Ranked: " . implode(' ', $ranked3) . "\n";
echo "Input Player: " . implode(' ', $player3) . "\n";
echo "Output Ranking: " . implode(' ', denseRanking($ranked3, $player3)) . "\n\n";
?>