<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container page-content">
    <div class="section-header">
        <h2>🛒 Keranjang Belanja</h2>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <div class="empty-icon">🛒</div>
            <h3>Keranjang kosong</h3>
            <p>Yuk pilih menu dulu di kantin!</p>
            <a href="/menu" class="btn btn-primary">Lihat Menu</a>
        </div>
    <?php else: ?>
        <div class="grid-2" style="grid-template-columns:1fr 360px;">
            <!-- ITEMS -->
            <div class="card card-body">
                <h3 style="margin-bottom:16px;">Item Pesanan (<?= count($items) ?>)</h3>
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <?php if ($item['gambar']): ?>
                                <img src="<?= base_url('uploads/products/' . $item['gambar']) ?>">
                            <?php else: ?>
                                <?php
                                    $icons = ['makanan'=>'🍛','minuman'=>'🧃','snack'=>'🍿','lainnya'=>'📦'];
                                    echo '<span style="font-size:1.5rem;">' . ($icons[$item['kategori']] ?? '🍽️') . '</span>';
                                ?>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-info">
                            <h4><?= esc($item['nama_produk']) ?></h4>
                            <span class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></span>
                        </div>
                        <form method="POST" action="/cart/update/<?= $item['id'] ?>" class="qty-control">
                            <button type="submit" name="jumlah" value="<?= $item['jumlah'] - 1 ?>">−</button>
                            <input type="text" value="<?= $item['jumlah'] ?>" readonly>
                            <button type="submit" name="jumlah" value="<?= $item['jumlah'] + 1 ?>">+</button>
                        </form>
                        <div class="cart-item-subtotal">
                            Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?>
                        </div>
                        <a href="/cart/remove/<?= $item['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus item ini?')">🗑️</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- SUMMARY -->
            <div>
                <div class="summary-card">
                    <h3 style="margin-bottom:16px;">📝 Ringkasan</h3>
                    <?php foreach ($items as $item): ?>
                        <div class="summary-row">
                            <span class="text-gray"><?= esc($item['nama_produk']) ?> × <?= $item['jumlah'] ?></span>
                            <span>Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    <a href="/checkout" class="btn btn-primary btn-lg btn-block mt-4">
                        Checkout →
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>