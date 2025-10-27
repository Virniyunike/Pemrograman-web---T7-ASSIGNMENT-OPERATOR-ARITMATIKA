<?php
$saldoAwal = 1000000;
$bunga = 0.0025;
$bulan = 11;

// Perhitungan tetap bunga sederhana (simple interest)
$totalBunga = $saldoAwal * $bunga * $bulan;
$saldoAkhir = $saldoAwal + $totalBunga;

// Gunakan number_format() untuk menambahkan titik sebagai pemisah ribuan
// format: number_format(angka, jumlah_desimal, 'pemisah_desimal', 'pemisah_ribuan')
$saldoAkhirFormatted = number_format($saldoAkhir, 0, ',', '.');

// Tampilkan variabel yang sudah diformat
echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".$saldoAkhirFormatted.",-";
?>