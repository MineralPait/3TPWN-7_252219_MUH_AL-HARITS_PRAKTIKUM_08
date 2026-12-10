
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Daftar Kategori";

$judulHalaman = "Daftar Kategori";

$sql = "SELECT
            k.id,
            k.nama_kategori,
            COUNT(b.id) AS jumlah_buku
        FROM kategori k
        LEFT JOIN buku b ON k.id = b.kategori_id
        GROUP BY k.id, k.nama_kategori
        ORDER BY k.nama_kategori";

$hasil = mysqli_query($koneksi, $sql);
$kategori = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <p class="ringkas">
        Daftar kategori dan jumlah buku yang tersedia.
    </p>

    <table class="tabel-data"> 
        <caption>Daftar Kategori Perpus Mini</caption>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Kategori</th>
                <th>Jumlah Buku</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kategori as $i => $k): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($k["nama_kategori"]) ?></td>
                    <td><?= (int)$k["jumlah_buku"] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php
require __DIR__ . "/partials/footer.php";
?>
