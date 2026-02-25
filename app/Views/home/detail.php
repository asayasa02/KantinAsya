<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container page-content">
    <a href="/menu" class="btn btn-sm btn-secondary mb-4">← Kembali ke Menu</a>

    <div class="grid-2">
        <!-- GAMBAR -->
        <div class="card">
            <div style="height:350px;background:linear-gradient(135deg,var(--green-100),var(--green-50));display:flex;align-items:center;justify-content:center;overflow:hidden;">
                <?php if ($product['gambar']): ?>
                    <img src="<?= base_url('uploads/products/' . $product['gambar']) ?>"
                         alt="<?= esc($product['nama_produk']) ?>"
                         style="width:100%;height:100%;object-fit:cover;">
                <?php else: ?>
                    <?php
                        $icons = ['makanan'=>'🍛','minuman'=>'🧃','snack'=>'🍿','lainnya'=>'📦'];
                    ?>
                    <span style="font-size:6rem;"><?= $icons[$product['kategori']] ?? '🍽️' ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- INFO -->
        <div>
            <span class="badge badge-<?= $product['kategori'] ?>"><?= esc($product['kategori']) ?></span>
            <h1 style="font-size:2rem;font-weight:900;margin:12px 0 8px;"><?= esc($product['nama_produk']) ?></h1>
            <p class="text-gray text-sm mb-4">oleh <?= esc($product['seller_name']) ?></p>

            <div style="font-size:2rem;font-weight:900;color:var(--green-600);margin-bottom:16px;">
                Rp <?= number_format($product['harga'], 0, ',', '.') ?>
            </div>

            <p style="color:var(--gray-600);line-height:1.8;margin-bottom:24px;">
                <?= esc($product['deskripsi']) ?>
            </p>

            <div class="product-stock <?= $product['stok'] <= 5 ? 'low' : '' ?>" style="font-size:1rem;margin-bottom:24px;">
                <?= $product['stok'] > 0 ? '✅ Stok tersedia: ' . $product['stok'] : '❌ Stok habis' ?>
            </div>

            <?php if (session()->get('user_role') === 'siswa' && $product['stok'] > 0): ?>
                <form method="POST" action="/cart/add" class="flex gap-2" style="align-items:flex-end;">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <div class="form-group" style="margin:0;flex:0 0 100px;">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" value="1" min="1"
                               max="<?= $product['stok'] ?>" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        🛒 Tambah ke Keranjang
                    </button>
                </form>
            <?php elseif (!session()->get('isLoggedIn')): ?>
                <a href="/login" class="btn btn-primary btn-lg">Login untuk Pesan</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>