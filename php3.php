<?php
echo "<h2>Deret C</h2>";

$deret = [1, 9, 2, 10, 3];

// Tambahkan dua angka berikutnya
$deret[] = 11;
$deret[] = 4;

echo "Hasil Deret C: " . implode(", ", $deret);
?>
