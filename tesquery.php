<?php

require "koneksi.php";
require "fungsi.php";

$kategori = ambilKategori($koneksi);
$buku = ambilBuku($koneksi);
$ringkasan = ringkasanBuku($koneksi);

echo "<h3>Daftar Kategori</h3>";
echo "<pre>";
print_r($kategori);
echo "</pre>";

echo "<h3>Daftar Buku</h3>";
echo "<pre>";
print_r($buku);
echo "</pre>";

echo "<h3>Ringkasan Buku</h3>";
echo "<pre>";
print_r($ringkasan);
echo "</pre>";

?>
