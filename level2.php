<?php

$nilai = [78, 55, 90, 64, 82, 47];
$kkm = 75;

$lulus = 0;
$belumLulus = 0;
$total = 0;

echo "<h2>LEVEL 2 - REKAP NILAI</h2>";

foreach ($nilai as $n) {

    $total += $n;

    if ($n >= $kkm) {
        $status = "LULUS";
        $lulus++;
    } else {
        $status = "BELUM LULUS";
        $belumLulus++;
    }


    echo "Nilai : $n <br>";
    echo "Status : $status <br>";
    echo "----------------------<br>";
}

$rataRata = $total / count($nilai);

echo "<br>";
echo "KKM : $kkm <br>";
echo "Jumlah Lulus : $lulus <br>";
echo "Jumlah Belum Lulus : $belumLulus <br>";
echo "Total Nilai : $total <br>";
echo "Rata-rata : " . number_format($rataRata, 2);

?>