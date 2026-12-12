<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Ubah Data Buku";
$pesan = "";
$kelasPesan = "pesan-error";

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

$buku = ambilBukuSatu($koneksi, $id);

if (!$buku) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!tokenSah()) {
        header("Location: index.php?status=token");
        exit;
    }

    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategoriId = (int)($_POST["kategori"] ?? 0);
    $tahun = (int)($_POST["tahun"] ?? 0);
    $stok = (int)($_POST["stok"] ?? -1);
    $rak = trim($_POST["rak"] ?? "");

    if ($judul === "" || $penulis === "" || $rak === "") {
        $pesan = "Judul, penulis, dan rak wajib diisi.";

    } elseif ($tahun < 1900 || $tahun > 2026 || $stok < 0) {
        $pesan = "Tahun atau stok tidak valid.";

    } else {

        $stmt = mysqli_prepare($koneksi,
            "UPDATE buku
             SET judul = ?, penulis = ?, kategori_id = ?,
                 tahun = ?, stok = ?, rak = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssiiisi",
            $judul, $penulis, $kategoriId, $tahun, $stok, $rak, $id
        );

        mysqli_stmt_execute($stmt);

        header("Location: index.php?status=ubah");
        exit;
    }
}

$kategori = ambilKategori($koneksi);

require __DIR__ . "/partials/header.php";
?>

<main class="konten">

    <h1><?= htmlspecialchars($judulHalaman) ?></h1>

    <?php if ($pesan !== ""): ?>
        <p class="<?= $kelasPesan ?>">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <input type="hidden" name="token"
               value="<?= htmlspecialchars(tokenCsrf()) ?>">

        <p>
            <label>Judul</label>
            <input type="text" name="judul"
                   value="<?= htmlspecialchars($buku["judul"]) ?>" required>
        </p>

        <p>
            <label>Penulis</label>
            <input type="text" name="penulis"
                   value="<?= htmlspecialchars($buku["penulis"]) ?>" required>
        </p>

        <p>
            <label>Kategori</label>
            <select name="kategori" required>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int)$k["id"] ?>"
                        <?= (int)$buku["kategori_id"] === (int)$k["id"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($k["nama_kategori"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Tahun</label>
            <input type="number" name="tahun"
                   value="<?= (int)$buku["tahun"] ?>" required>
        </p>

        <p>
            <label>Stok</label>
            <input type="number" name="stok"
                   value="<?= (int)$buku["stok"] ?>" required>
        </p>

        <p>
            <label>Rak</label>
            <input type="text" name="rak"
                   value="<?= htmlspecialchars($buku["rak"]) ?>" required>
        </p>

        <button type="submit">Simpan Perubahan</button>

        <a href="index.php">Batal</a>

    </form>

</main>

<?php
require __DIR__ . "/partials/footer.php";
?>