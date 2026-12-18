<?php

// Function menghitung rata-rata
function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

// Function menentukan grade
function tentukanGrade($rata) {
    if ($rata >= 90) {
        return "A";
    } elseif ($rata >= 80) {
        return "B";
    } elseif ($rata >= 70) {
        return "C";
    } else {
        return "D";
    }
}

// Data siswa
$siswa = [
    ["nama" => "aulia", "nilai" => [88, 76, 92]],
    ["nama" => "Sinta", "nilai" => [65, 70, 60]],
    ["nama" => "Fajar", "nilai" => [95, 90, 98]],
    ["nama" => "Maya", "nilai" => [72, 68, 80]]
];

$totalRata = 0;
$nilaiTertinggi = 0;
$namaTertinggi = "";

echo "<h2>LEVEL 3 - REKAP FUNCTION</h2>";

foreach ($siswa as $data) {

    $rata = hitungRata($data["nilai"]);
    $grade = tentukanGrade($rata);

    $totalRata += $rata;

    foreach ($data["nilai"] as $n) {
        if ($n > $nilaiTertinggi) {
            $nilaiTertinggi = $n;
            $namaTertinggi = $data["nama"];
        }
    }

    echo "Nama : " . $data["nama"] . "<br>";
    echo "Nilai : " . implode(", ", $data["nilai"]) . "<br>";
    echo "Rata-rata : " . number_format($rata, 2) . "<br>";
    echo "Grade : " . $grade . "<br>";
    echo "----------------------<br>";
}

// Menghitung rata-rata kelas
$rataKelas = $totalRata / count($siswa);

echo "<br>";
echo "Rata-rata Kelas : " .
     number_format($rataKelas, 2) . "<br>";

echo "Nilai Tertinggi : " . $nilaiTertinggi . "<br>";
echo "Pemilik Nilai Tertinggi : " . $namaTertinggi;

?>