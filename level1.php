<?php
// LEVEL 1: TOTAL BELANJA + DISKON

$barang = [
    ["nama" => "Buku", "harga" => 5000, "jumlah" => 4],
    ["nama" => "Pensil", "harga" => 2000, "jumlah" => 2],
    ["nama" => "Penghapus", "harga" => 1000, "jumlah" => 1]
];

$total = 0;

echo "=== TOTAL BELANJA ===<br>";

foreach ($barang as $b) {
    $subtotal = $b["harga"] * $b["jumlah"];
    $total += $subtotal; "<br>";

    echo $b["nama"] . " = Rp" . $subtotal . "<br>";
}

$diskon = $total * 10 / 100;
$totalBayar = $total - $diskon;

echo "<br>"; 
echo "Total Belanja : Rp" . $total . "<br>";
echo "Diskon 10%    : Rp" . $diskon . "<br>";
echo "Total Bayar   : Rp" . $totalBayar . "<br>";

?>