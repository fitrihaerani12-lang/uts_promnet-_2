<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>HEYRACAFE</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
</head>
<body>
  <header class="bg-primary text-white py-3">
    <div class="d-flex justify-content-between align-items-center container">
      <h1 class="h4 mb-0">HEYRACAFE</h1>
      <nav class="navbar navbar-expand-lg navbar-dark">
        <button class="navbar-toggler" type="button" id="menuToggle">
          <span class="navbar-toggler-icon"></span>
        </button>
      </nav>
    </div>
  </header>

  <section class="text-center my-4 container">
    <h2 class="fw-bold">Selamat Datang Di HEYRACAFE</h2>
    <p class="text-muted mb-3">Pilih Menu Favoritmu</p>
    <div class="btn-group" role="group" aria-label="Filter Menu">
      <button type="button" id="btn-semua" class="btn btn-outline-primary">Tampilkan Semua</button>
      <button type="button" id="btn-makanan" class="btn btn-outline-primary">Makanan</button>
      <button type="button" id="btn-minuman" class="btn btn-outline-primary">Minuman</button>
    </div>
  </section>

  <main class="container">
    <div class="row" id="produk-list">
      <?php
      $products = [
        ['id' => 1, 'nama' => 'Mochi', 'kategori' => 'Makanan', 'harga' => 68000, 'gambar' => 'img/menu_1.jpg'],
        ['id' => 2, 'nama' => 'Cireng', 'kategori' => 'Makanan', 'harga' => 46000, 'gambar' => 'img/menu_2.jpg'],
        ['id' => 3, 'nama' => 'Lengkeng Ice', 'kategori' => 'Minuman', 'harga' => 35000, 'gambar' => 'img/menu_3.jpg'],
        ['id' => 4, 'nama' => 'Macha Ice', 'kategori' => 'Minuman', 'harga' => 56000, 'gambar' => 'img/menu_4.jpg'],
        ['id' => 5, 'nama' => 'Mix Dimsum', 'kategori' => 'Makanan', 'harga' => 88000, 'gambar' => 'img/menu_5.jpg'],
        ['id' => 6, 'nama' => 'Leci Ice', 'kategori' => 'Minuman', 'harga' => 40000, 'gambar' => 'img/menu_6.jpg'],
      ];

      foreach ($products as $product) { ?>
        <div class="col-md-4 mb-4 produk-item" data-kategori="<?php echo $product['kategori']; ?>">
          <div class="card h-100">
            <img src="<?php echo $product['gambar']; ?>" class="card-img-top" alt="<?php echo $product['nama']; ?>" />
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo $product['nama']; ?></h5>
              <p class="card-text text-muted"><?php echo $product['kategori']; ?></p>
              <p class="text-primary fw-bold mb-3">Rp <?php echo number_format($product['harga'],0,',','.'); ?></p>
              <button type="button" class="btn btn-success w-100 mt-auto btn-tambah-keranjang" data-id="<?php echo $product['id']; ?>">
                <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
              </button>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </main>

  <section class="container my-4">
    <h3>Keranjang Belanja</h3>
    <ul id="cart-items" class="list-group mb-3"></ul>
    <p><strong>Total: Rp <span id="cart-total">0</span></strong></p>
  </section>

  <footer class="pb-5 bg-primary text-center pt-5">
      <div>Copyright &copy; HEYRACAFE | UTS PEMPROGRAMAN INTERNET</div>
  </footer>

  <script>
    window.products = <?php echo json_encode($products, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
  </script>
  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
