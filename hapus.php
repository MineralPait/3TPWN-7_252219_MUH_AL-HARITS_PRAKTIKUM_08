
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

if (!tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM buku WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

// Memeriksa apakah data berhasil dihapus
if (mysqli_stmt_affected_rows($stmt) > 0) {
    header("Location: index.php?status=hapus");
} else {
    header("Location: index.php?status=tidak-ada");
}

exit;
