<?php
echo "<h2>Deret B</h2>";

$deret = [2, 2, 3, 3, 4];

// Tambahkan dua angka berikutnya
$deret[] = 4; // 4 muncul dua kali
$deret[] = 5;

echo "Hasil Deret B: " . implode(", ", $deret);
?>