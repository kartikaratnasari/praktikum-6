<?php
echo "<h2>Deret A</h2>";

$deret = [4, 6, 9, 13, 18];

// Lanjutkan dua angka berikutnya
for ($i = 0; $i < 2; $i++) {
    $n = count($deret);
    $selisih = $deret[$n - 1] - $deret[$n - 2]; // cari selisih terakhir
    $deret[] = $deret[$n - 1] + ($selisih + 1);
}

echo "Hasil Deret A: " . implode(", ", $deret);
?>
