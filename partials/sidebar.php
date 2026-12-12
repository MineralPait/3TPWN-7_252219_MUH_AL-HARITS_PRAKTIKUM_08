
<aside class="sidebar" id="tambah">

    <h2>Cari buku</h2>

    <form action="index.php" method="get" class="form-buku">
        <p>
            <label for="cari">Kata kunci</label>
            <input type="text" id="cari" name="cari"
                   value="<?= htmlspecialchars($kataCari ?? '') ?>">
        </p>

        <button type="submit">Cari</button>
    </form>

    <h2>Urutkan Buku</h2>

    <form action="index.php" method="get" class="form-buku">

        <input type="hidden" name="cari"
               value="<?= htmlspecialchars($kataCari ?? '') ?>">

        <input type="hidden" name="kategori"
               value="<?= (int)$kategoriAktif ?>">

        <p>
            <label for="urut">Urutkan berdasarkan</label>

            <select id="urut" name="urut">
                <option value="judul"
                    <?= ($urut ?? "judul") === "judul" ? "selected" : "" ?>>
                    Judul A-Z
                </option>

                <option value="tahun"
                    <?= ($urut ?? "") === "tahun" ? "selected" : "" ?>>
                    Tahun terbaru
                </option>

                <option value="stok"
                    <?= ($urut ?? "") === "stok" ? "selected" : "" ?>>
                    Stok paling sedikit
                </option>
            </select>
        </p>

        <button type="submit">Terapkan</button>

    </form>

    <h2>Kategori</h2>

    <ul>
        <li>
            <a href="index.php"
               class="<?= $kategoriAktif === 0 ? 'aktif' : '' ?>">
                Semua kategori
            </a>
        </li>

        <?php foreach ($kategori as $k): ?>
            <li>
                <a href="index.php?kategori=<?= (int)$k['id'] ?>"
                   class="<?= $kategoriAktif === (int)$k['id'] ? 'aktif' : '' ?>">
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Ringkasan</h2>

    <p>Total judul: <?= (int)$ringkasan['jumlah_judul'] ?></p>
    <p>Total stok: <?= (int)$ringkasan['total_stok'] ?></p>

    <h2>Tambah buku</h2>

    <form action="index.php" method="post" class="form-buku">
        <input type="hidden" name="token"
            value="<?= htmlspecialchars(tokenCsrf()) ?>">

        <p>
            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" required>
        </p>

        <p>
            <label for="penulis">Penulis</label>
            <input type="text" id="penulis" name="penulis" required>
        </p>

        <p>
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int)$k['id'] ?>">
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="tahun">Tahun</label>
            <input type="number" id="tahun" name="tahun"
                   min="1900" max="2026" required>
        </p>

        <p>
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok"
                   min="0" required>
        </p>

        <p>
            <label for="rak">Rak</label>
            <input type="text" id="rak" name="rak"
                   maxlength="20" required>
        </p>

        <button type="submit" name="simpan">Tambah</button>

    </form>

</aside>
