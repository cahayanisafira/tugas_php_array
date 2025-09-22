<?php
$siswa = [
    "apil" => 85,
    "ipil" => 70,
    "upil" => 90,
    "epil"   => 75,
    "opil"  => 80
];

foreach ($siswa as $nama => $nilai) {
    if ($nilai > 75) {
        $keterangan = "Lulus";
    } else {
        $keterangan = "Tidak Lulus";
    }

    echo "Nama: $nama, Nilai: $nilai, Keterangan: $keterangan<br>";
}
?>
