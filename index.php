
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$pesanError = "";
$pesan = isset($_GET["berhasil"])
    ? "Buku berhasil ditambahkan."
    : "";
$kelasPesan = "pesan-sukses";

$kategoriId = (int)($_GET["kategori"] ?? 0);
$kategoriAktif = $kategoriId;
$kataCari = trim($_GET["cari"] ?? "");
$urut = $_GET["urut"] ?? "judul";

// Validasi pilihan sorting
if (!in_array($urut, ["judul", "tahun", "stok"], true)) {
    $urut = "judul";
}

// Proses tambah buku
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan"])) {

    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategoriBaru = (int)($_POST["kategori"] ?? 0);
    $tahun = (int)($_POST["tahun"] ?? 0);
    $stok = (int)($_POST["stok"] ?? -1);
    $rak = trim($_POST["rak"] ?? "");

    if ($judul === "" || $penulis === "" || $rak === "") {
        $pesan = "Judul, penulis, dan rak wajib diisi.";
        $kelasPesan = "pesan-error";

    } elseif ($tahun < 1900 || $tahun > 2026 || $stok < 0) {
        $pesan = "Tahun atau stok tidak valid.";
        $kelasPesan = "pesan-error";

    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO buku
            (judul, penulis, kategori_id, tahun, stok, rak)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssiiis",
            $judul,
            $penulis,
            $kategoriBaru,
            $tahun,
            $stok,
            $rak
        );

        mysqli_stmt_execute($stmt);

        header("Location: index.php?berhasil=1");
        exit;
    }
}

// Mengambil data dari database
try {
    $kategori = ambilKategori($koneksi);

    if ($kataCari !== "") {
        $buku = cariBuku($koneksi, $kataCari, $kategoriId, $urut);
    } else {
        $buku = ambilBuku($koneksi, $kategoriId, $urut);
    }

    $ringkasan = ringkasanBuku($koneksi);

} catch (mysqli_sql_exception $e) {

    error_log("Query gagal: " . $e->getMessage());

    $kategori = [];
    $buku = [];

    $ringkasan = [
        "jumlah_judul" => 0,
        "total_stok" => 0
    ];

    $pesanError = "Data buku sedang tidak dapat ditampilkan.";
}

require __DIR__ . "/partials/header.php";
?>

<main class="konten">

    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <?php if ($pesan !== ""): ?>
        <p class="<?= $kelasPesan ?>">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <p class="ringkas">
        Menampilkan <?= count($buku) ?> dari
        <?= (int)$ringkasan["jumlah_judul"] ?> judul.
    </p>

    <?php if ($pesanError !== ""): ?>

        <p class="pesan-error">
            <?= htmlspecialchars($pesanError) ?>
        </p>

    <?php elseif (count($buku) === 0): ?>

        <p class="ringkas">
            Belum ada buku pada kategori ini.
        </p>

    <?php else: ?>

        <table class="tabel-data">

            <caption>
                Koleksi <?= NAMA_APLIKASI ?>
            </caption>

            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Rak</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($buku as $b): ?>

                    <tr>
                        <td><?= htmlspecialchars($b["judul"]) ?></td>

                        <td><?= htmlspecialchars($b["penulis"]) ?></td>

                        <td><?= htmlspecialchars($b["kategori"]) ?></td>

                        <td><?= labelTahun((int)$b["tahun"]) ?></td>

                        <td>
                            <?= (int)$b["stok"] ?>
                            &middot;
                            <?= labelStok((int)$b["stok"]) ?>
                        </td>

                        <td><?= htmlspecialchars($b["rak"]) ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</main>

<?php
require __DIR__ . "/partials/sidebar.php";
require __DIR__ . "/partials/footer.php";
?>
