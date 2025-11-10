<?php
$produk = [
    ["nama" => "Sambel Gedor Cumi",         "kategori" => "Makanan", "harga" => 12000, "gambar" => "BS/img/sambel cumi.png"],
    ["nama" => "Sambel Gedor Lambung",      "kategori" => "Makanan", "harga" => 10000, "gambar" => "BS/img/sambel mampus.png"],
    ["nama" => "Sambel Gedor Ori",          "kategori" => "Makanan", "harga" => 8000, "gambar" => "BS/img/Sambel ori.png"],
    ["nama" => "Sambel Gedor Seuhah" ,      "kategori" => "Makanan", "harga" => 12000, "gambar" => "BS/img/sambelbara.png"],
    ["nama" => "Paketan Gedor 1",           "kategori" => "Makanan", "harga" => 35000, "gambar" => "BS/img/Paketan 1.png"],
    ["nama" => "Paketan Gedor 2",           "kategori" => "Makanan", "harga" => 65000, "gambar" => "BS/img/Paketan 2.png"],
    ["nama" => "Es Jeruk Gedor",            "kategori" => "Minuman", "harga" => 5000, "gambar" => "BS/img/es jeruk gedor.png"],
    ["nama" => "Es Teh Gedor",              "kategori" => "Minuman", "harga" => 5000, "gambar" => "BS/img/es teh gedor.png"],
    ["nama" => "Es Kopi Gedor",             "kategori" => "Minuman", "harga" => 6000, "gambar" => "BS/img/es kopi gedor.png"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Sambel Gedor</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<!-- Nav Section -->
    <nav>
        <h1>Sambel Gedor Universe</h1>
    </nav>
<!-- Nav End -->


<!-- Katalog Section -->
    <section id="katalog" style="text-align:center;">
        <h1>Sambel Gedor Universe | Gedor Lambungmu!</h1>
        <h4>Pilih menu favoritmu!</h4>
<!-- Filter Box -->
        <div class="filter-box">
            <button onclick="filterProduk('Semua')">Tampilkan Semua</button>
            <button onclick="filterProduk('Makanan')">Makanan</button>
            <button onclick="filterProduk('Minuman')">Minuman</button>
        </div>
<!-- List Menu -->
        <div id="produk-list">
            <?php foreach ($produk as $index => $item): ?>
                <div class="produk" data-kategori="<?= $item['kategori'] ?>">
                    <div class="img-box">
                        <?php 
                            $src = implode('/', array_map('rawurlencode', explode('/', $item['gambar'])));
                        ?>
                        <img src="<?= htmlspecialchars($src) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
                    </div>
                    <h3><?= $item['nama'] ?></h3>
                    <p><strong>Kategori:</strong> <?= $item['kategori'] ?></p>
                    <p class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                    <div class="meta">
                        <button class="btn-primary" onclick="tambahKeranjang(<?= $index ?>)">Tambah ke Keranjang</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<!-- Katalog Section End -->

<!-- Keranjang Section -->
    <section id="keranjang">
        <h2>Keranjang Belanja</h2>
        <ul id="keranjang-list"></ul>
        <p id="total-harga">Total: Rp 0</p>
    </section>
<!-- Keranjang Section End -->

<!-- Footer -->
    <footer>
        &copy; <?= date('Y') ?> Sambel Gedor Universe
    </footer>
<!-- Footer End -->

    <script src="script.js"></script>
</body>
</html>
