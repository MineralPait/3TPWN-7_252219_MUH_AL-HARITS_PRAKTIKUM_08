
<?php

const NAMA_APLIKASI = "Perpus Mini";

function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

function labelTahun(int $tahun): string
{
    $dekade = intdiv($tahun, 10) * 10;

    return $dekade . "-an";
}

function ambilKategori(mysqli $koneksi): array
{
    $sql = "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori";

    $hasil = mysqli_query($koneksi, $sql);

    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// Mengambil data buku
function ambilBuku(mysqli $koneksi, int $kategoriId = 0, string $urut = "judul"): array
{
    $pengurutan = [
        "judul" => "b.judul ASC",
        "tahun" => "b.tahun DESC",
        "stok" => "b.stok ASC"
    ];

    $orderBy = $pengurutan[$urut] ?? $pengurutan["judul"];

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok,
                   b.rak, b.kategori_id,
                   k.nama_kategori AS kategori
            FROM buku b
            JOIN kategori k ON b.kategori_id = k.id";

    if ($kategoriId > 0) {
        $sql .= " WHERE b.kategori_id = ?";
    }

    $sql .= " ORDER BY " . $orderBy;

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($kategoriId > 0) {
        mysqli_stmt_bind_param($stmt, "i", $kategoriId);
    }

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

function ringkasanBuku(mysqli $koneksi): array
{
    $sql = "SELECT
                COUNT(*) AS jumlah_judul,
                COALESCE(SUM(stok), 0) AS total_stok
            FROM buku";

    $hasil = mysqli_query($koneksi, $sql);

    return mysqli_fetch_assoc($hasil);
}

function tanggalServer(): string
{
    date_default_timezone_set("Asia/Makassar");

    return date("d-m-Y");
}

// Mencari buku
function cariBuku(mysqli $koneksi, string $kataCari, int $kategoriId = 0, string $urut = "judul"): array
{
    $pengurutan = [
        "judul" => "b.judul ASC",
        "tahun" => "b.tahun DESC",
        "stok" => "b.stok ASC"
    ];

    $orderBy = $pengurutan[$urut] ?? $pengurutan["judul"];

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok,
                   b.rak, b.kategori_id,
                   k.nama_kategori AS kategori
            FROM buku b
            JOIN kategori k ON b.kategori_id = k.id
            WHERE (b.judul LIKE ? OR b.penulis LIKE ?)";

    if ($kategoriId > 0) {
        $sql .= " AND b.kategori_id = ?";
    }

    $sql .= " ORDER BY " . $orderBy;

    $stmt = mysqli_prepare($koneksi, $sql);

    $pola = "%" . $kataCari . "%";

    if ($kategoriId > 0) {
        mysqli_stmt_bind_param($stmt, "ssi", $pola, $pola, $kategoriId);
    } else {
        mysqli_stmt_bind_param($stmt, "ss", $pola, $pola);
    }

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

?>
