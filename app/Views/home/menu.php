<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container page-content">
    <div class="section-header">
        <h2>📋 Menu Kantin</h2>
    </div>

    <!-- FILTER KATEGORI -->
    <div class="kategori-filter">
        <a href="/menu?kategori=semua" class="<?= $activeKategori === 'semua' ? 'active' : '' ?>">🍽️ Semua</a>
        <a href="/menu?kategori=makanan" class="<?= $activeKategori === 'makanan' ? 'active' : '' ?>">🍛 Makanan</a>
        <a href="/menu?kategori=minuman" class="<?= $activeKategori === 'minuman' ? 'active' : '' ?>">🧃 Minuman</a>
        <a href="/menu?kategori=snack" class="<?= $activeKategori === 'snack' ? 'active' : '' ?>">🍿 Snack</a>
        <a href="/menu?kategori=lainnya" class="<?= $activeKategori === 'lainnya' ? 'active' : '' ?>">📦 Lainnya</a>
    </div>

    <!-- PRODUCT GRID -->
    <div class="product-grid">
        <?php if (empty($products)): ?>
            <div class="empty-state" style="grid-column:1/-1;">
                <div class="empty-icon">🔍</div>
                <h3>Tidak ada produk</h3>
                <p>Coba kategori lain ya!</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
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