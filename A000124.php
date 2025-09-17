<?php
// Fungsi rekursif untuk menghasilkan deret A000124 sampai elemen ke-n
function a000124($n) {
    // Basis: jika n=1, kembalikan array dengan elemen 1
    if ($n == 1) return [1];

    // Rekursif: panggil fungsi untuk n-1 untuk mendapatkan deret sebelumnya
    $prev = a000124($n - 1);

    // Hitung elemen berikutnya dengan menambahkan (n-1) ke elemen terakhir deret sebelumnya
    $next = $prev[count($prev) - 1] + ($n - 1);

    // Tambahkan elemen baru ke array deret
    $prev[] = $next;

    // Kembalikan array deret yang sudah diperbarui
    return $prev;
}

//pemanggilan fungsi dengan 3 input berbeda dan menampilkan output
echo "Input: 7\nOutput: " . implode('-', a000124(7)) . "\n\n";
echo "Input: 5\nOutput: " . implode('-', a000124(5)) . "\n\n";
echo "Input: 3\nOutput: " . implode('-', a000124(3)) . "\n\n";
?>