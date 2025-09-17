<?php
// Fungsi utama untuk mencari palindrome tertinggi dengan maksimal k perubahan
function highestPalindrome($s, $k) {
    $arr = str_split($s); // Ubah string menjadi array karakter
    $n = count($arr);

    // Hitung minimal perubahan yang diperlukan agar string menjadi palindrome
    $minChanges = countChanges($arr, 0, $n - 1);
    if ($minChanges > $k) return -1; // Jika minimal perubahan lebih dari k, tidak mungkin

    // Bangun palindrome tertinggi dengan sisa perubahan k
    $result = buildPalindrome($arr, 0, $n - 1, $k);

    return implode('', $result); // Gabungkan array menjadi string
}

// Fungsi rekursif untuk menghitung minimal perubahan agar menjadi palindrome
function countChanges($arr, $left, $right) {
    if ($left >= $right) return 0; // Basis: jika sudah bertemu/tumpang tindih

    // Jika karakter berbeda, perlu 1 perubahan
    $change = ($arr[$left] != $arr[$right]) ? 1 : 0;

    // Rekursif ke pasangan berikutnya
    return $change + countChanges($arr, $left + 1, $right - 1);
}

// Fungsi rekursif untuk membangun palindrome tertinggi dengan sisa k perubahan
function buildPalindrome($arr, $left, $right, $k) {
    if ($left > $right) return $arr; // Basis: sudah selesai

    if ($left == $right) {
        // Posisi tengah (untuk string ganjil)
        if ($k > 0 && $arr[$left] != '9') {
            $arr[$left] = '9'; // Maksimalkan digit tengah jika masih ada sisa k
        }
        return $arr;
    }

    $leftChar = $arr[$left];
    $rightChar = $arr[$right];

    if ($leftChar != $rightChar) {
        // Jika berbeda, harus ubah minimal satu digit
        if ($k >= 2) {
            // Jika sisa k cukup, ubah keduanya ke '9' untuk nilai maksimal
            $arr[$left] = '9';
            $arr[$right] = '9';
            return buildPalindrome($arr, $left + 1, $right - 1, $k - 2);
        } else {
            // Jika k hanya cukup untuk 1 perubahan, ubah yang lebih kecil ke yang lebih besar
            if ($leftChar > $rightChar) {
                $arr[$right] = $leftChar;
            } else {
                $arr[$left] = $rightChar;
            }
            return buildPalindrome($arr, $left + 1, $right - 1, $k - 1);
        }
    } else {
        // Jika sama, coba ubah keduanya ke '9' jika sisa k >= 2 dan bukan '9'
        if ($k >= 2 && $arr[$left] != '9') {
            $arr[$left] = '9';
            $arr[$right] = '9';
            return buildPalindrome($arr, $left + 1, $right - 1, $k - 2);
        } else {
            // Jika tidak, lanjutkan tanpa perubahan
            return buildPalindrome($arr, $left + 1, $right - 1, $k);
        }
    }
}

//pemanggilan fungsi dengan 3 input berbeda dan menampilkan output
echo "Input: string=3943, k=1\nOutput: " . highestPalindrome("3943", 1) . "\n\n";
echo "Input: string=932239, k=2\nOutput: " . highestPalindrome("932239", 2) . "\n\n";
echo "Input: string=12321, k=1\nOutput: " . highestPalindrome("12321", 1) . "\n\n";
?>