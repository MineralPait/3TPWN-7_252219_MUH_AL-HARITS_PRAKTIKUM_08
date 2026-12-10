<?php
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

session_start();

if (isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $sandi = $_POST["sandi"] ?? "";

    if ($username === "" || $sandi === "") {
        $pesan = "Username dan sandi wajib diisi.";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id, nama, sandi, peran FROM pengguna WHERE username = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);

        if ($user && password_verify($sandi, $user["sandi"])) {
            session_regenerate_id(true);

            $_SESSION["id"] = (int)$user["id"];
            $_SESSION["nama"] = $user["nama"];
            $_SESSION["peran"] = $user["peran"];

            header("Location: index.php");
            exit;
        } else {
            $pesan = "Username atau sandi salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &raquo; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-login">

<main class="kartu-login">
    <h1>Masuk ke <?= NAMA_APLIKASI ?></h1>
    <p class="ringkas">Gunakan akun yang sudah terdaftar.</p>

    <?php if ($pesan !== ""): ?>
        <p class="pesan-error"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="post" class="form-login">
        <p>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </p>

        <p>
            <label for="sandi">Sandi</label>
            <input type="password" id="sandi" name="sandi" required>
        </p>

        <button type="submit">Masuk</button>
    </form>
</main>

</body>
</html>
