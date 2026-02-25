<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- HERO -->
<div class="hero">
    <h1>🍔 KantinAsya Digital</h1>
    <p>Pesan makanan & minuman kantin sekolah tanpa antre. Tinggal klik, duduk, dan tunggu!</p>
    <a href="/menu" class="btn btn-lg" style="background:white;color:var(--green-700);font-weight:800;">
        Lihat Menu →
    </a>
</div>

<div class="container page-content">
    <!-- KATEGORI -->
    <div class="section-header">
        <h2>🔥 Menu Populer</h2>
        <a href="/menu" class="btn btn-sm btn-outline">Lihat Semua</a>
    </div>

    <div class="product-grid">
        <?php if (empty($products)): ?>
            <div class="empty-state" style="grid-column:1/-1;">
                <div class="empty-icon">🍽️</div>
                <h3>Belum ada menu</h3>
                <p>Tunggu penjual menambahkan produk ya!</p>
            </div>
        <?php else: ?>
            <?php foreach (array_slice($products, 0, 8) as $product): ?>
                <div class="card product-card">
                    <div class="card-img-wrap">
                        <?php if ($product['gambar']): ?>
                            <img src="<?= base_url('uploads/products/' . $product['gambar']) ?>"
                                 alt="<?= esc($product['nama_produk']) ?>">
                        <?php else: ?>
                            <span class="placeholder-img">
                                <?php
                                    $icons = ['makanan'=>'🍛','minuman'=>'🧃','snack'=>'🍿','lainnya'=>'📦'];
                                    echo $icons[$product['kategori']] ?? '🍽️';
                                ?>
                            </span>
                        <?php endif; ?>
                        <span class="kategori-badge"><?= esc($product['kategori']) ?></span>
                    </div>
                    <div class="card-body">
                        <h3 class="product-name"><?= esc($product['nama_produk']) ?></h3>
                        <div class="product-price">Rp <?= number_format($product['harga'], 0, ',', '.') ?></div>
                        <div class="product-stock <?= $product['stok'] <= 5 ? 'low' : '' ?>">
                            <?= $product['stok'] > 0 ? 'Stok: ' . $product['stok'] : '❌ Habis' ?>
                        </div>
                        <div class="card-actions">
                            <a href="/menu/<?= $product['id'] ?>" class="btn btn-sm btn-secondary">Detail</a>
                            <?php if (session()->get('user_role') === 'siswa' && $product['stok'] > 0): ?>
                                <form method="POST" action="/cart/add" style="margin:0;">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <input type="hidden" name="jumlah" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary">+ Keranjang</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>