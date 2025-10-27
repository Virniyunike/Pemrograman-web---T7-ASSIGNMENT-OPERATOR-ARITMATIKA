<?php
$jumlahUang = 1575250;

// Menampilkan judul dengan format angka yang rapi
echo "<h3>Rincian penarikan uang: Rp. " . number_format($jumlahUang, 0, ',', '.') . ",-</h3>";

// Variabel sisa
$sisa = $jumlahUang;

/* MODIFIKASI:
   Kita gabungkan perhitungan jumlah lembar (pembagian)
   dan perhitungan sisa (modulo) dalam satu baris
   agar lebih ringkas.
*/
$sa = (int)($sisa / 100000); $sisa %= 100000;
$sb = (int)($sisa / 50000);  $sisa %= 50000;
$sc = (int)($sisa / 20000);  $sisa %= 20000;
$sd = (int)($sisa / 5000);   $sisa %= 5000;
$se = (int)($sisa / 100);    $sisa %= 100;
$sf = (int)($sisa / 50);     // $sisa %= 50; (Sisa terakhir 0)


/*
   MODIFIKASI TAMPILAN:
   Menggunakan <ul> (Unordered List) dan <strong> (Bold)
   untuk hasil yang lebih jelas dan terstruktur.
*/
echo "<ul>";
echo "<li>Jumlah Rp. 100.000 : <strong>".$sa."</strong> lembar</li>";
echo "<li>Jumlah Rp. 50.000  : <strong>".$sb."</strong> lembar</li>";
echo "<li>Jumlah Rp. 20.000  : <strong>".$sc."</strong> lembar</li>";
echo "<li>Jumlah Rp. 5.000   : <strong>".$sd."</strong> lembar</li>";
echo "<li>Jumlah Rp. 100     : <strong>".$se."</strong> keping</li>";
echo "<li>Jumlah Rp. 50      : <strong>".$sf."</strong> keping</li>";
echo "</ul>";

?>